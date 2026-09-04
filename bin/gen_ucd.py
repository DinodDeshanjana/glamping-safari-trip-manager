import os, html as H
os.makedirs('docs/diagrams', exist_ok=True)

def actor(aid, label, x, y, fill='#dae8fc', stroke='#6c8ebf'):
    return ('<mxCell id="' + aid + '" value="' + H.escape(label) + '" '
        'style="shape=mxgraph.uml.actor;whiteSpace=wrap;html=1;align=center;'
        'verticalLabelPosition=bottom;verticalAlign=top;fillColor=' + fill + ';strokeColor=' + stroke + ';fontSize=12;" '
        'vertex="1" parent="1"><mxGeometry x="' + str(x) + '" y="' + str(y) + '" width="60" height="80" as="geometry"/></mxCell>')

def uc(uid, label, x, y, w=200, h=50):
    return ('<mxCell id="' + uid + '" value="' + H.escape(label) + '" '
        'style="ellipse;whiteSpace=wrap;html=1;fontSize=11;align=center;fillColor=#ffffff;strokeColor=#333333;" '
        'vertex="1" parent="1"><mxGeometry x="' + str(x) + '" y="' + str(y) + '" width="' + str(w) + '" height="' + str(h) + '" as="geometry"/></mxCell>')

def edge(eid, src, tgt, label='', style='endArrow=none;html=1;'):
    return ('<mxCell id="' + eid + '" value="' + H.escape(label) + '" style="' + style + '" '
        'edge="1" parent="1" source="' + src + '" target="' + tgt + '">'
        '<mxGeometry relative="1" as="geometry"/></mxCell>')

def incl(eid, src, tgt):
    return edge(eid, src, tgt, '<<include>>', 'dashed=1;endArrow=open;endFill=0;html=1;fontSize=10;')

def ext(eid, src, tgt):
    return edge(eid, src, tgt, '<<extend>>', 'dashed=1;endArrow=open;endFill=0;html=1;fontSize=10;exitX=0;exitY=0.5;exitDx=0;exitDy=0;')

def rect(rid, label, x, y, w, h, fill='none', stroke='#333333', sw=2, fsize=14, fstyle=1, dashed=False):
    d = 'dashed=1;' if dashed else ''
    return ('<mxCell id="' + rid + '" value="' + H.escape(label) + '" '
        'style="rounded=0;whiteSpace=wrap;html=1;verticalAlign=top;fontSize=' + str(fsize) + ';fontStyle=' + str(fstyle) + ';'
        'fillColor=' + fill + ';strokeColor=' + stroke + ';strokeWidth=' + str(sw) + ';' + d + '" '
        'vertex="1" parent="1"><mxGeometry x="' + str(x) + '" y="' + str(y) + '" width="' + str(w) + '" height="' + str(h) + '" as="geometry"/></mxCell>')

def lbl(lid, text, x, y, w, fill='#fff2cc', stroke='#d6b656'):
    return ('<mxCell id="' + lid + '" value="' + H.escape(text) + '" '
        'style="text;html=1;strokeColor=' + stroke + ';fillColor=' + fill + ';align=center;verticalAlign=middle;'
        'whiteSpace=wrap;rounded=1;arcSize=50;fontStyle=1;fontSize=11;" '
        'vertex="1" parent="1"><mxGeometry x="' + str(x) + '" y="' + str(y) + '" width="' + str(w) + '" height="26" as="geometry"/></mxCell>')

def txt(tid, text, x, y, w, h, align='left', fsize=11, fstyle=0):
    return ('<mxCell id="' + tid + '" value="' + H.escape(text) + '" '
        'style="text;html=1;strokeColor=none;fillColor=none;align=' + align + ';fontSize=' + str(fsize) + ';fontStyle=' + str(fstyle) + ';" '
        'vertex="1" parent="1"><mxGeometry x="' + str(x) + '" y="' + str(y) + '" width="' + str(w) + '" height="' + str(h) + '" as="geometry"/></mxCell>')

C = []

# Title
C.append('<mxCell id="title" value="&lt;b style=&quot;font-size:18px;&quot;&gt;Use Case Diagram &amp;#8211; GLOW-Safari&lt;/b&gt;&lt;br/&gt;'
    '&lt;i style=&quot;font-size:12px;color:#555;&quot;&gt;A Web-Based Glamping and Wildlife Safari Trip Management System | MIT 32046&lt;/i&gt;" '
    'style="text;html=1;strokeColor=none;fillColor=none;align=center;verticalAlign=middle;whiteSpace=wrap;" '
    'vertex="1" parent="1"><mxGeometry x="450" y="12" width="1600" height="55" as="geometry"/></mxCell>')

# System boundary
C.append(rect('sys_bnd', 'GLOW-Safari System', 195, 80, 1870, 1440))
# External boundary
C.append(rect('ext_bnd', '&lt;&lt;external system&gt;&gt;\nEmail Service (PHPMailer/SMTP)', 2100, 830, 260, 120, fill='#f5f5f5', stroke='#666666', sw=1, fsize=11, fstyle=2, dashed=True))

# === ACTORS ===
C.append(actor('a_cust', 'Customer', 50, 590))
C.append(actor('a_fo', 'Front Office\nOfficer', 2120, 270))
C.append(actor('a_fin', 'Finance\nOfficer', 2120, 480))
C.append(actor('a_ops', 'Operations\nCoordinator', 2120, 700))
C.append(actor('a_adm', 'System\nAdministrator', 2120, 990))
C.append(actor('a_email', 'Gmail SMTP', 2190, 860, fill='#f5f5f5', stroke='#666666'))

# === GROUP LABELS ===
C.append(lbl('g_auth', 'Authentication', 280, 92, 780, '#fff2cc', '#d6b656'))
C.append(lbl('g_cust', 'Customer Functions', 205, 278, 210, '#dae8fc', '#6c8ebf'))
C.append(lbl('g_fo', 'Front Office', 1045, 250, 210, '#d5e8d4', '#82b366'))
C.append(lbl('g_fin', 'Finance', 1405, 250, 210, '#ffe6cc', '#d79b00'))
C.append(lbl('g_ops', 'Operations', 1770, 250, 210, '#e1d5e7', '#9673a6'))
C.append(lbl('g_adm', 'System Administration', 365, 1005, 1590, '#f8cecc', '#b85450'))

# === AUTHENTICATION ===
C.append(uc('uc_reg', 'Register\nAccount', 285, 130, 195, 55))
C.append(uc('uc_login', 'Login', 520, 130, 195, 50))
C.append(uc('uc_logout', 'Logout', 760, 130, 195, 50))

# === CUSTOMER USE CASES ===
C.append(uc('uc_search', 'Search Available\nAccommodation', 205, 285, 205, 55))
C.append(uc('uc_create', 'Create Online\nBooking', 205, 375, 205, 55))
C.append(uc('uc_my_bks', 'View My Bookings', 205, 465, 205, 50))
C.append(uc('uc_bk_det', 'View Booking\nDetails', 205, 545, 205, 55))
C.append(uc('uc_cancel', 'Cancel Booking', 205, 635, 205, 50))
C.append(uc('uc_dl_inv', 'Download Invoice', 205, 715, 205, 50))
C.append(uc('uc_profile', 'Update Profile', 205, 795, 205, 50))
C.append(uc('uc_notifs', 'View Notifications', 205, 875, 205, 50))

# Sub-use cases for Create Booking
C.append(uc('uc_promo', 'Apply Promo Code', 510, 315, 195, 50))
C.append(uc('uc_saf_add', 'Add Safari Package', 510, 390, 195, 50))
C.append(uc('uc_meal_add', 'Add Meal Plan', 510, 465, 195, 50))
C.append(uc('uc_reg_gst', 'Register Guest\nDetails', 510, 540, 195, 55))
C.append(uc('uc_upload', 'Upload Payment\nSlip', 510, 620, 195, 55))

# === FRONT OFFICE USE CASES ===
C.append(uc('uc_ci', 'Check-In Guest', 1045, 275, 205, 50))
C.append(uc('uc_co', 'Check-Out Guest', 1045, 355, 205, 50))
C.append(uc('uc_walkin', 'Create Walk-in\nBooking', 1045, 435, 205, 55))
C.append(uc('uc_recpay', 'Record Cash/Card\nPayment', 1045, 515, 205, 55))
C.append(uc('uc_arrivals', 'View Arrivals &\nDepartures', 1045, 595, 205, 55))
C.append(uc('uc_tstat', 'View Tent Status\nBoard', 1045, 675, 205, 55))
C.append(uc('uc_fo_inv', 'Generate Invoice', 1045, 755, 205, 50))

# === FINANCE USE CASES ===
C.append(uc('uc_rev_pend', 'Review Pending\nPayments', 1405, 275, 205, 55))
C.append(uc('uc_verify', 'Verify Payment\nSlip', 1405, 355, 205, 55))
C.append(uc('uc_reject', 'Reject Payment\nSlip', 1405, 435, 205, 55))
C.append(uc('uc_refund', 'Issue Refund', 1405, 515, 205, 50))
C.append(uc('uc_rev_rep', 'View Revenue\nReports', 1405, 595, 205, 55))

# === OPERATIONS USE CASES ===
C.append(uc('uc_assign', 'Assign Vehicle\nto Safari', 1770, 275, 205, 55))
C.append(uc('uc_upd_sf', 'Update Safari\nStatus', 1770, 355, 205, 55))
C.append(uc('uc_mgr_veh', 'Manage Vehicles\n(CRUD)', 1770, 435, 205, 55))
C.append(uc('uc_meal_sch', 'View Meal\nSchedule', 1770, 515, 205, 55))
C.append(uc('uc_daily', 'View Daily\nSafari Report', 1770, 595, 205, 55))

# Email UC inside boundary
C.append(uc('uc_email', 'Send Email\nNotification', 1770, 695, 205, 55))

# === ADMIN USE CASES ===
C.append(uc('uc_mgr_usr', 'Manage Users', 370, 1030, 195, 50))
C.append(uc('uc_mgr_tnt', 'Manage Tent\nTypes & Tents', 590, 1030, 195, 55))
C.append(uc('uc_mgr_spk', 'Manage Safari\nPackages', 810, 1030, 195, 55))
C.append(uc('uc_mgr_mp', 'Manage Meal\nPlans', 1030, 1030, 195, 55))
C.append(uc('uc_mgr_prm', 'Manage\nPromotions', 1250, 1030, 195, 55))
C.append(uc('uc_mgr_sp', 'Manage Seasonal\nPricing', 1470, 1030, 195, 55))
C.append(uc('uc_mgr_cfg', 'Configure System\nSettings', 1700, 1030, 195, 55))
C.append(uc('uc_adm_bks', 'View & Manage\nAll Bookings', 370, 1135, 195, 55))
C.append(uc('uc_adm_pay', 'Verify/Reject\nPayments', 590, 1135, 195, 55))
C.append(uc('uc_adm_can', 'Cancel Any\nBooking', 810, 1135, 195, 55))

# === ACTOR ASSOCIATIONS ===
for u in ['uc_reg','uc_login','uc_logout','uc_search','uc_create','uc_my_bks',
          'uc_bk_det','uc_cancel','uc_dl_inv','uc_profile','uc_notifs']:
    C.append(edge('c_'+u, 'a_cust', u))

for u in ['uc_login','uc_ci','uc_co','uc_walkin','uc_recpay','uc_arrivals','uc_tstat','uc_fo_inv']:
    C.append(edge('fo_'+u, 'a_fo', u))

for u in ['uc_login','uc_rev_pend','uc_verify','uc_reject','uc_refund','uc_rev_rep']:
    C.append(edge('fi_'+u, 'a_fin', u))

for u in ['uc_login','uc_assign','uc_upd_sf','uc_mgr_veh','uc_meal_sch','uc_daily']:
    C.append(edge('op_'+u, 'a_ops', u))

for u in ['uc_login','uc_mgr_usr','uc_mgr_tnt','uc_mgr_spk','uc_mgr_mp',
          'uc_mgr_prm','uc_mgr_sp','uc_mgr_cfg','uc_adm_bks','uc_adm_pay','uc_adm_can']:
    C.append(edge('ad_'+u, 'a_adm', u))

C.append(edge('em_email', 'a_email', 'uc_email'))

# === INCLUDE / EXTEND ===
C.append(incl('in_guest',  'uc_create', 'uc_reg_gst'))
C.append(incl('in_upload', 'uc_create', 'uc_upload'))
C.append(ext('ex_promo',   'uc_promo',    'uc_create'))
C.append(ext('ex_safari',  'uc_saf_add',  'uc_create'))
C.append(ext('ex_meal',    'uc_meal_add', 'uc_create'))
C.append(incl('in_em1', 'uc_create', 'uc_email'))
C.append(incl('in_em2', 'uc_verify', 'uc_email'))
C.append(incl('in_em3', 'uc_reject', 'uc_email'))
C.append(incl('in_em4', 'uc_cancel', 'uc_email'))
C.append(incl('in_em5', 'uc_co',     'uc_email'))

# === LEGEND ===
C.append(rect('leg', '', 50, 1360, 360, 158, fill='#f9f9f9', stroke='#333333', sw=1, fsize=12, fstyle=1))
C.append(txt('lt', 'Legend', 50, 1362, 360, 22, align='center', fsize=12, fstyle=1))
C.append(txt('la', 'Stick figure = Actor (system user / external system)', 62, 1386, 338, 20))
C.append(txt('lb', 'Ellipse  = Use Case (system function)', 62, 1406, 338, 20))
C.append(txt('lc', 'Plain line  = Association (actor uses the use case)', 62, 1426, 338, 20))
C.append(txt('ld', '- - -> <<include>>  = always included sub-flow', 62, 1446, 338, 20))
C.append(txt('le', '- - -> <<extend>>   = optional extension point', 62, 1466, 338, 20))
C.append(txt('lf', 'Rectangle  = System boundary  |  Dashed rect = External', 62, 1486, 338, 20))

header = ('<?xml version="1.0" encoding="UTF-8"?>\n'
    '<mxfile host="app.diagrams.net" modified="2026-08-30T12:00:00.000Z" agent="Mozilla/5.0" version="21.0.0" type="device">\n'
    '  <diagram id="ucd_glowsafari" name="Use Case Diagram - GLOW-Safari">\n'
    '    <mxGraphModel dx="2000" dy="1600" grid="1" gridSize="10" guides="1" '
    'tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" '
    'pageWidth="2550" pageHeight="1620" background="#ffffff" math="0" shadow="0">\n'
    '      <root>\n        <mxCell id="0" />\n        <mxCell id="1" parent="0" />\n')
footer = '\n      </root>\n    </mxGraphModel>\n  </diagram>\n</mxfile>'

with open('docs/diagrams/use_case_diagram_glowsafari.drawio', 'w', encoding='utf-8') as f:
    f.write(header + '\n'.join(C) + footer)
print('UCD_SUCCESS')
