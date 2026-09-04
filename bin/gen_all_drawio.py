import os, html

os.makedirs('docs/diagrams', exist_ok=True)

def build_diagram(diag_id, name, title, participants, events):
    xml = []
    xml.append(f'  <diagram id="{diag_id}" name="{html.escape(name)}">')
    xml.append('    <mxGraphModel dx="1600" dy="1000" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="1500" pageHeight="1100" background="#ffffff" math="0" shadow="0">')
    xml.append('      <root>')
    xml.append('        <mxCell id="0" />')
    xml.append('        <mxCell id="1" parent="0" />')
    
    # Title
    t_val = f'&lt;b style=&quot;font-size: 16px;&quot;&gt;{html.escape(title)}&lt;/b&gt;&lt;br&gt;&lt;i style=&quot;font-size: 12px; color: #555555;&quot;&gt;System: GLOW-Safari | Course: MIT 32046 Software Development Project&lt;/i&gt;'
    xml.append(f'        <mxCell id="title" value="{t_val}" style="text;html=1;strokeColor=none;fillColor=none;align=center;verticalAlign=middle;whiteSpace=wrap;rounded=0;" vertex="1" parent="1"><mxGeometry x="300" y="15" width="850" height="40" as="geometry" /></mxCell>')
    
    # Lifelines
    p_x = {}
    x_curr = 60
    for idx, (p_id, p_label, p_type, fill, stroke) in enumerate(participants):
        p_x[p_id] = x_curr + 60
        ll_val = f'&lt;b&gt;{html.escape(p_label)}&lt;/b&gt;&lt;br&gt;({html.escape(p_type)})'
        xml.append(f'        <mxCell id="ll_{p_id}" value="{ll_val}" style="shape=umlLifeline;perimeter=lifelinePerimeter;whiteSpace=wrap;html=1;container=1;collapsible=0;recursiveResize=0;outlineConnect=0;fillColor={fill};strokeColor={stroke};fontStyle=1;size=40;" vertex="1" parent="1"><mxGeometry x="{x_curr}" y="70" width="130" height="900" as="geometry" /></mxCell>')
        xml.append(f'        <mxCell id="act_{p_id}" value="" style="html=1;points=[];perimeter=orthogonalPerimeter;fillColor={fill};strokeColor={stroke};" vertex="1" parent="ll_{p_id}"><mxGeometry x="60" y="60" width="10" height="820" as="geometry" /></mxCell>')
        x_curr += 190

    # Messages & Frames
    for idx, ev in enumerate(events):
        ev_type = ev[0]
        if ev_type == 'msg':
            _, num, src, dst, text, is_dashed, color = ev
            dash_style = 'dashed=1;endArrow=open;endSize=8;' if is_dashed else 'endArrow=block;'
            stroke_style = f'strokeColor={color};fontColor={color};' if color else ''
            y_pos = 140 + (idx * 28)
            msg_val = html.escape(f'{num}. {text}')
            xml.append(f'        <mxCell id="msg_{idx}" value="{msg_val}" style="html=1;verticalAlign=bottom;rounded=0;{dash_style}{stroke_style}" edge="1" parent="1" source="act_{src}" target="act_{dst}"><mxGeometry relative="1" as="geometry"><mxPoint x="{p_x[src]}" y="{y_pos}" as="sourcePoint"/><mxPoint x="{p_x[dst]}" y="{y_pos}" as="targetPoint"/></mxGeometry></mxCell>')
        elif ev_type == 'frame':
            _, f_label, x_f, y_f, w_f, h_f, color = ev
            f_val = f'&lt;b&gt;{html.escape(f_label)}&lt;/b&gt;'
            xml.append(f'        <mxCell id="frame_{idx}" value="{f_val}" style="shape=umlFrame;whiteSpace=wrap;html=1;fillColor=none;strokeColor={color};fontColor={color};width=260;height=20;" vertex="1" parent="1"><mxGeometry x="{x_f}" y="{y_f}" width="{w_f}" height="{h_f}" as="geometry" /></mxCell>')

    xml.append('      </root>')
    xml.append('    </mxGraphModel>')
    xml.append('  </diagram>')
    return '\n'.join(xml)

# --- 1. Customer Online Booking Wizard ---
p1 = [
    ('cust', ':Customer', 'Actor', '#dae8fc', '#6c8ebf'),
    ('ui', 'UI: BookingWizard', 'View Template', '#e1d5e7', '#9673a6'),
    ('ctrl', ':BookingController', 'Controller', '#ffe6cc', '#d79b00'),
    ('svc', ':BookingService', 'Domain Service', '#d5e8d4', '#82b366'),
    ('avail', ':AvailabilityEngine', 'Domain Service', '#d5e8d4', '#82b366'),
    ('price', ':PricingEngine', 'Domain Service', '#d5e8d4', '#82b366'),
    ('db', ':Database (MySQL)', 'Active Record / PDO', '#f8cecc', '#b85450')
]
e1 = [
    ('msg', 1, 'cust', 'ui', 'Submit Stay Dates, Tent ID, Guests (POST /booking/step1)', False, None),
    ('msg', 2, 'ui', 'ctrl', 'postStep1(requestData)', False, None),
    ('msg', 3, 'ctrl', 'svc', 'createPreBooking(userId, tentId, checkIn, checkOut, guests)', False, None),
    ('msg', 4, 'svc', 'db', 'beginTransaction() & SELECT ... FROM tents WHERE id=? FOR UPDATE', False, '#b85450'),
    ('msg', 5, 'svc', 'avail', 'isTentAvailable(tentId, checkIn, checkOut)', False, None),
    ('msg', 6, 'avail', 'db', 'Query active overlapping bookings count', False, None),
    ('msg', 7, 'avail', 'svc', 'Return available: true', True, None),
    ('msg', 8, 'svc', 'db', 'INSERT INTO bookings (status: pre_booking, expires_at: NOW()+20m)', False, '#b85450'),
    ('msg', 9, 'svc', 'ctrl', 'commit() & Return bookingId', True, None),
    ('msg', 10, 'ctrl', 'ui', 'HTTP 302 Redirect (/booking/step2)', True, None),
    ('frame', 'loop [For each selected Safari & Meal Plan]', 40, 440, 1380, 80, '#0066CC'),
    ('msg', 11, 'cust', 'ctrl', 'Add Safari Package & Meal Plan (POST /booking/step2)', False, None),
    ('msg', 12, 'ctrl', 'svc', 'addSafari() & addMeal(bookingId, packageId, mealId, guests, date)', False, None),
    ('msg', 13, 'svc', 'db', 'INSERT INTO safaris & INSERT INTO booking_meals', False, '#b85450'),
    ('frame', 'loop [For each Guest 1..N]', 40, 540, 1380, 80, '#0066CC'),
    ('msg', 14, 'cust', 'ctrl', 'Enter Guest Manifest Details (POST /booking/step3)', False, None),
    ('msg', 15, 'ctrl', 'svc', 'addGuest(bookingId, guestData)', False, None),
    ('msg', 16, 'svc', 'db', 'INSERT INTO guests & INSERT INTO booking_guests', False, '#b85450'),
    ('msg', 17, 'cust', 'ctrl', 'Review Breakdown & Submit Promo Code (POST /booking/step4)', False, None),
    ('msg', 18, 'ctrl', 'price', 'calculateTotal(bookingId) & applyPromotion(promoCode)', False, None),
    ('msg', 19, 'price', 'db', 'Query seasonal multipliers & coupon validity', False, None),
    ('msg', 20, 'price', 'svc', 'Return grand total, deposit amount, discount', True, None),
    ('msg', 21, 'svc', 'db', 'confirmBooking(): UPDATE bookings SET status=payment_pending, expires_at=NULL', False, '#b85450'),
    ('msg', 22, 'cust', 'ctrl', 'Upload Bank Transfer Slip [JPG/PNG/PDF] (POST /booking/step5)', False, None),
    ('msg', 23, 'ctrl', 'svc', 'uploadPaymentSlip(bookingId, $_FILES[slip])', False, None),
    ('msg', 24, 'svc', 'db', 'INSERT payments (status: pending) & payment_evidence, UPDATE bookings', False, '#b85450'),
    ('msg', 25, 'svc', 'db', 'notifyRole(Finance Officer, New Slip Uploaded)', False, None),
    ('msg', 26, 'ctrl', 'cust', 'Return success & Render Step 6 Confirmation Summary', True, '#009900')
]

d1 = build_diagram('diag_booking', '1. Customer Booking & Concurrency Lock', 'UML Sequence Diagram: Customer Online Booking Wizard & Concurrency Lock (SD-01)', p1, e1)

# --- 2. Finance Payment Verification ---
p2 = [
    ('fin', ':FinanceOfficer', 'Actor', '#dae8fc', '#6c8ebf'),
    ('ctrl', ':FinanceController', 'Controller', '#ffe6cc', '#d79b00'),
    ('pay', ':Payment', 'Active Record Model', '#f8cecc', '#b85450'),
    ('book', ':Booking', 'Active Record Model', '#f8cecc', '#b85450'),
    ('notify', ':NotificationService', 'Communication', '#d5e8d4', '#82b366'),
    ('mail', ':EmailService', 'PHPMailer / SMTP', '#d5e8d4', '#82b366')
]
e2 = [
    ('msg', 1, 'fin', 'ctrl', 'Request Pending Slips Queue (GET /staff/finance/pending)', False, None),
    ('msg', 2, 'ctrl', 'pay', 'pendingWithEvidence(): Query payments joined with payment_evidence', False, None),
    ('msg', 3, 'ctrl', 'fin', 'Render Pending Slips Queue View with Slip Preview Links', True, None),
    ('msg', 4, 'fin', 'ctrl', 'View Slip Proof (GET /staff/finance/slip/{id})', False, None),
    ('msg', 5, 'ctrl', 'fin', 'Stream inline slip image/PDF from storage/uploads/payment_slips/', True, None),
    ('frame', 'alt [Payment Slip Verified as Valid]', 40, 310, 1180, 240, '#0066CC'),
    ('msg', 6, 'fin', 'ctrl', 'Click Verify (POST /staff/finance/verify/{id})', False, '#009900'),
    ('msg', 7, 'ctrl', 'pay', 'beginTransaction() & update(id, [status => verified])', False, '#b85450'),
    ('msg', 8, 'ctrl', 'book', 'update(bookingId, [status => confirmed])', False, '#b85450'),
    ('msg', 9, 'ctrl', 'book', 'Tent::update(tentId, [status => occupied]) & commit()', False, '#b85450'),
    ('msg', 10, 'ctrl', 'notify', 'notifyUser(userId, Payment Verified) & notifyRole(Operations, Safari Ready)', False, None),
    ('msg', 11, 'ctrl', 'mail', 'sendBookingConfirmed(bookingId): SMTP Handshake & log to email_logs', False, None),
    ('frame', 'alt [else: Payment Slip Rejected]', 40, 570, 1180, 190, '#CC0000'),
    ('msg', 12, 'fin', 'ctrl', 'Click Reject with Notes (POST /staff/finance/reject/{id})', False, '#CC0000'),
    ('msg', 13, 'ctrl', 'pay', 'update(id, [status => rejected]) & update notes in payment_evidence', False, '#b85450'),
    ('msg', 14, 'ctrl', 'book', 'update(bookingId, [status => payment_pending])', False, '#b85450'),
    ('msg', 15, 'ctrl', 'notify', 'notifyUser(userId, Payment Rejected: Please re-upload slip)', False, None),
    ('msg', 16, 'ctrl', 'mail', 'sendPaymentRejected(bookingId, reason): Send rejection email to customer', False, None),
    ('msg', 17, 'ctrl', 'fin', 'Return Flash Message & HTTP 302 Redirect to /staff/finance/pending', True, '#009900')
]

d2 = build_diagram('diag_finance', '2. Finance Payment Verification', 'UML Sequence Diagram: Payment Slip Verification & Rejection Workflow (SD-02)', p2, e2)

# --- 3. Front Office Check-Out & Invoicing ---
p3 = [
    ('fo', ':FrontOfficeOfficer', 'Actor', '#dae8fc', '#6c8ebf'),
    ('ctrl', ':FrontOfficeController', 'Controller', '#ffe6cc', '#d79b00'),
    ('book', ':Booking', 'Active Record Model', '#f8cecc', '#b85450'),
    ('inv', ':Invoice', 'Active Record Model', '#f8cecc', '#b85450'),
    ('db', ':Database (MySQL)', 'Sequence Generator & Locks', '#f8cecc', '#b85450')
]
e3 = [
    ('msg', 1, 'fo', 'ctrl', 'Request Check-Out Form (GET /staff/front_office/check_out/{id})', False, None),
    ('msg', 2, 'ctrl', 'book', 'withDetails(bookingId): Fetch stay info & outstanding balance amount', False, None),
    ('msg', 3, 'ctrl', 'fo', 'Render Check-Out View with Balance Summary', True, None),
    ('frame', 'opt [Booking has outstanding balance_amount > 0]', 40, 230, 980, 70, '#0066CC'),
    ('msg', 4, 'fo', 'ctrl', 'Collect Balance in Cash/Card (POST /staff/front_office/payment/{id})', False, None),
    ('msg', 5, 'ctrl', 'db', 'Payment::create([type => balance, method => cash, status => verified])', False, '#b85450'),
    ('msg', 6, 'fo', 'ctrl', 'Submit Check-Out (POST /staff/front_office/check_out/{id})', False, '#0066CC'),
    ('msg', 7, 'ctrl', 'inv', 'nextNumberForDate(CURDATE())', False, None),
    ('msg', 8, 'inv', 'db', 'SELECT last_number FROM invoice_sequences WHERE sequence_date=? FOR UPDATE', False, '#b85450'),
    ('msg', 9, 'inv', 'db', 'UPDATE invoice_sequences SET last_number = last_number + 1', False, '#b85450'),
    ('msg', 10, 'inv', 'ctrl', 'Return formatted string: INV-YYYYMMDD-001', True, None),
    ('msg', 11, 'ctrl', 'inv', 'Invoice::create([invoice_number => seq, total_amount => total, status => paid])', False, '#b85450'),
    ('msg', 12, 'ctrl', 'book', 'Booking::update(bookingId, [status => checked_out, balance_amount => 0])', False, '#b85450'),
    ('msg', 13, 'ctrl', 'db', 'Tent::update(tentId, [status => available]) [Release Room Hold]', False, '#b85450'),
    ('msg', 14, 'ctrl', 'fo', 'HTTP 302 Redirect to /staff/front_office/invoice/{id}', True, '#009900')
]

d3 = build_diagram('diag_checkout', '3. Front-Office Check-Out & Invoicing', 'UML Sequence Diagram: Front-Office Guest Check-Out & Atomic Invoicing (SD-03)', p3, e3)

# --- 4. Safari Vehicle Dispatch & Conflict Check ---
p4 = [
    ('op', ':OperationsCoordinator', 'Actor', '#dae8fc', '#6c8ebf'),
    ('ctrl', ':OperationsCoordinatorController', 'Controller', '#ffe6cc', '#d79b00'),
    ('svc', ':ResourceAllocationService', 'Domain Service', '#d5e8d4', '#82b366'),
    ('assign', ':SafariAssignment', 'Active Record Model', '#f8cecc', '#b85450'),
    ('db', ':Database (MySQL)', 'vehicles & safaris tables', '#f8cecc', '#b85450')
]
e4 = [
    ('msg', 1, 'op', 'ctrl', 'Request Assignment Form (GET /staff/operations_coordinator/assign/{id})', False, None),
    ('msg', 2, 'ctrl', 'svc', 'getBusyVehicleIds(safariDate, startTime, endTime)', False, None),
    ('msg', 3, 'svc', 'db', 'Query vehicles with overlapping assigned safaris on date', False, None),
    ('msg', 4, 'svc', 'ctrl', 'Return array of busyVehicleIds', True, None),
    ('msg', 5, 'ctrl', 'op', 'Render Assignment View (Available Jeeps & Drivers Filtered)', True, None),
    ('frame', 'alt [Selected Vehicle Free of Schedule Conflict]', 40, 290, 980, 160, '#0066CC'),
    ('msg', 6, 'op', 'ctrl', 'Submit Vehicle Assignment (POST /staff/operations_coordinator/assign/safari)', False, '#009900'),
    ('msg', 7, 'ctrl', 'svc', 'assignVehicleToSafari(safariId, vehicleId)', False, None),
    ('msg', 8, 'svc', 'assign', 'UPDATE safari_assignments SET vehicle_id=?, status=assigned, assigned_at=NOW()', False, '#b85450'),
    ('msg', 9, 'svc', 'db', 'Safari::update(safariId, [status => assigned])', False, '#b85450'),
    ('msg', 10, 'ctrl', 'op', 'Flash Vehicle successfully assigned & Redirect to Dashboard', True, '#009900'),
    ('frame', 'alt [else: Conflict Detected]', 40, 470, 980, 120, '#CC0000'),
    ('msg', 11, 'ctrl', 'svc', 'Detect vehicle occupied in requested time window', False, '#CC0000'),
    ('msg', 12, 'svc', 'ctrl', 'Throw DomainException(Vehicle already assigned in this time slot)', True, '#CC0000'),
    ('msg', 13, 'ctrl', 'op', 'Render Error Flash Message on Assignment Form', True, '#CC0000')
]

d4 = build_diagram('diag_safari', '4. Safari Dispatch & Conflict Check', 'UML Sequence Diagram: Safari Vehicle Dispatch & Conflict Detection (SD-04)', p4, e4)

header = '<?xml version="1.0" encoding="UTF-8"?>\n<mxfile host="app.diagrams.net" modified="2026-08-30T06:55:00.000Z" agent="Mozilla/5.0" version="21.0.0" type="device">\n'
footer = '\n</mxfile>'

with open('docs/diagrams/1_sequence_diagram_customer_booking.drawio', 'w', encoding='utf-8') as f:
    f.write(header + d1 + footer)

with open('docs/diagrams/2_sequence_diagram_payment_verification.drawio', 'w', encoding='utf-8') as f:
    f.write(header + d2 + footer)

with open('docs/diagrams/3_sequence_diagram_frontoffice_checkout.drawio', 'w', encoding='utf-8') as f:
    f.write(header + d3 + footer)

with open('docs/diagrams/4_sequence_diagram_safari_dispatch.drawio', 'w', encoding='utf-8') as f:
    f.write(header + d4 + footer)

with open('docs/diagrams/all_sequence_diagrams_multi_tab.drawio', 'w', encoding='utf-8') as f:
    f.write(header + d1 + '\n' + d2 + '\n' + d3 + '\n' + d4 + footer)

print('SUCCESS_DRAWIO_FILES_UPDATED_WITH_MXPOINT')
