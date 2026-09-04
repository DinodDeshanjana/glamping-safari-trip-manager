import os, html as H

os.makedirs('docs/diagrams', exist_ok=True)

def ahtml(attrs):
    lines = []
    for t, n in attrs:
        s = H.escape(n)
        if t == 'PK':
            lines.append('<b>PK  ' + s + '</b>')
        elif t == 'FK':
            lines.append('<u>FK  ' + s + '</u>')
        else:
            lines.append('&nbsp;&nbsp;&nbsp;' + s)
    return '<br/>'.join(lines)

def ent(eid, label, x, y, w, h, attrs, fc, sc):
    ah = H.escape(ahtml(attrs))
    lv = H.escape(label)
    return (
        '<mxCell id="' + eid + '" value="' + lv + '" '
        'style="swimlane;fontStyle=1;align=center;startSize=28;fillColor=' + fc + ';strokeColor=' + sc + ';'
        'fontSize=12;fontColor=#000000;" vertex="1" parent="1">'
        '<mxGeometry x="' + str(x) + '" y="' + str(y) + '" width="' + str(w) + '" height="' + str(h) + '" as="geometry"/></mxCell>\n'
        '<mxCell id="' + eid + '_a" value="' + ah + '" '
        'style="text;html=1;strokeColor=none;fillColor=none;align=left;verticalAlign=top;'
        'spacingLeft=5;overflow=hidden;rotatable=0;fontSize=11;" vertex="1" '
        'parent="' + eid + '" connectable="0">'
        '<mxGeometry x="0" y="28" width="' + str(w) + '" height="' + str(h - 28) + '" as="geometry"/></mxCell>'
    )

def rel(eid, src, tgt, lbl, sa, ea):
    return (
        '<mxCell id="' + eid + '" value="' + H.escape(lbl) + '" '
        'style="edgeStyle=entityRelationEdgeStyle;html=1;'
        'startArrow=' + sa + ';startFill=0;endArrow=' + ea + ';endFill=0;fontSize=10;exitX=1;exitY=0.5;exitDx=0;exitDy=0;" '
        'edge="1" parent="1" source="' + src + '" target="' + tgt + '">'
        '<mxGeometry relative="1" as="geometry"/></mxCell>'
    )

BLU = ('#dae8fc', '#6c8ebf')
GRN = ('#d5e8d4', '#82b366')
ORG = ('#ffe6cc', '#d79b00')
GRY = ('#f5f5f5', '#666666')

E = [
    ('tent_type_images','tent_type_images',50,80,200,120,[
        ('PK','id'),('FK','tent_type_id'),('','image_path'),('','sort_order')],*GRY),
    ('tent_types','tent_types',270,80,215,205,[
        ('PK','id'),('','name'),('','capacity'),('','has_ac'),('','has_private_bath'),
        ('','has_private_pool'),('','base_price_per_night'),('','description')],*GRN),
    ('tents','tents',505,80,200,120,[
        ('PK','id'),('FK','tent_type_id'),('','tent_number'),('','status')],*BLU),
    ('seasonal_pricing','seasonal_pricing',270,305,200,145,[
        ('PK','id'),('','season_name'),('','start_date'),('','end_date'),('','multiplier')],*GRN),
    ('roles','roles',725,80,185,80,[('PK','id'),('','role_name')],*GRN),
    ('users','users',725,180,200,165,[
        ('PK','id'),('','full_name'),('','email'),('','phone'),
        ('','password_hash'),('FK','role_id')],*BLU),
    ('customers','customers',725,365,200,145,[
        ('PK','id'),('FK','user_id'),('','nationality'),
        ('','passport_number'),('','address')],*BLU),
    ('login_attempts','login_attempts',50,290,200,120,[
        ('PK','id'),('','identifier'),('','ip_address'),('','attempted_at')],*GRY),
    ('bookings','bookings',945,80,240,365,[
        ('PK','id'),('','booking_reference'),('FK','user_id'),('FK','tent_id'),
        ('','check_in'),('','check_out'),('','number_of_guests'),('','total_amount'),
        ('','deposit_amount'),('','balance_amount'),('','promo_code'),
        ('','discount_amount'),('','status'),('','cancellation_reason'),
        ('','expires_at'),('','created_at')],*BLU),
    ('guests','guests',725,530,200,185,[
        ('PK','id'),('','full_name'),('','document_type'),('','document_number'),
        ('','nationality'),('','date_of_birth'),('','dietary_notes')],*BLU),
    ('booking_guests','booking_guests',945,465,200,100,[
        ('PK','id'),('FK','booking_id'),('FK','guest_id')],*ORG),
    ('promotions','promotions',50,445,200,185,[
        ('PK','id'),('','code'),('','discount_type'),('','value'),
        ('','valid_from'),('','valid_to'),('','min_nights')],*GRN),
    ('payments','payments',1205,80,200,185,[
        ('PK','id'),('FK','booking_id'),('','payment_type'),('','amount'),
        ('','payment_method'),('','payment_date'),('','status')],*BLU),
    ('payment_evidence','payment_evidence',1425,80,205,145,[
        ('PK','id'),('FK','payment_id'),('','file_path'),
        ('','uploaded_at'),('','notes')],*BLU),
    ('invoices','invoices',1205,285,200,185,[
        ('PK','id'),('FK','booking_id'),('','invoice_number'),('','invoice_date'),
        ('','total_amount'),('','tax_amount'),('','status')],*BLU),
    ('invoice_sequences','invoice_sequences',1425,285,205,80,[
        ('PK','sequence_date'),('','last_number')],*GRY),
    ('notifications','notifications',1205,490,200,185,[
        ('PK','id'),('FK','user_id'),('','type'),('','message'),
        ('FK','booking_id'),('','is_read'),('','created_at')],*GRY),
    ('email_logs','email_logs',1205,695,200,205,[
        ('PK','id'),('FK','booking_id'),('','recipient'),('','email_type'),
        ('','subject'),('','status'),('','error_message'),('','created_at')],*GRY),
    ('safari_packages','safari_packages',1660,80,225,205,[
        ('PK','id'),('','name'),('','safari_type'),('','start_time'),('','end_time'),
        ('','duration'),('','base_price_per_person'),('','description')],*GRN),
    ('safari_package_images','safari_package_images',1905,80,205,120,[
        ('PK','id'),('FK','safari_package_id'),('','image_path'),('','sort_order')],*GRY),
    ('safaris','safaris',1660,305,205,165,[
        ('PK','id'),('FK','booking_id'),('FK','safari_package_id'),
        ('','safari_date'),('','guest_count'),('','status')],*BLU),
    ('safari_assignments','safari_assignments',1660,490,205,145,[
        ('PK','id'),('FK','safari_id'),('FK','vehicle_id'),
        ('','status'),('','assigned_at')],*ORG),
    ('vehicles','vehicles',1905,240,205,185,[
        ('PK','id'),('','name'),('','capacity'),('','type'),
        ('','license_plate'),('','driver_name'),('','driver_phone')],*GRN),
    ('meal_plans','meal_plans',1660,660,225,205,[
        ('PK','id'),('','name'),('','meal_type'),('','start_time'),('','end_time'),
        ('','plan_type'),('','base_price_per_person'),('','description')],*GRN),
    ('meal_plan_images','meal_plan_images',1905,660,205,120,[
        ('PK','id'),('FK','meal_plan_id'),('','image_path'),('','sort_order')],*GRY),
    ('booking_meals','booking_meals',1425,465,205,145,[
        ('PK','id'),('FK','booking_id'),('FK','meal_plan_id'),
        ('','meal_date'),('','guest_count')],*ORG),
    ('system_settings','system_settings',50,655,200,100,[
        ('PK','id'),('','setting_key'),('','setting_value')],*GRY),
]

R = [
    ('r01','roles','users','has','ERmandOne','ERmany'),
    ('r02','users','customers','extends','ERmandOne','ERzeroToOne'),
    ('r03','tent_types','tents','categorises','ERmandOne','ERmany'),
    ('r04','tent_types','tent_type_images','has gallery','ERmandOne','ERmany'),
    ('r05','safari_packages','safari_package_images','has gallery','ERmandOne','ERmany'),
    ('r06','meal_plans','meal_plan_images','has gallery','ERmandOne','ERmany'),
    ('r07','users','bookings','places','ERmandOne','ERmany'),
    ('r08','tents','bookings','assigned to','ERmandOne','ERmany'),
    ('r09','bookings','safaris','includes','ERmandOne','ERmany'),
    ('r10','safari_packages','safaris','defines','ERmandOne','ERmany'),
    ('r11','safaris','safari_assignments','assigned via','ERone','ERzeroToOne'),
    ('r12','vehicles','safari_assignments','used in','ERmandOne','ERmany'),
    ('r13','bookings','booking_meals','has','ERmandOne','ERmany'),
    ('r14','meal_plans','booking_meals','selected via','ERmandOne','ERmany'),
    ('r15','bookings','booking_guests','has','ERmandOne','ERmany'),
    ('r16','guests','booking_guests','linked via','ERmandOne','ERmany'),
    ('r17','bookings','payments','generates','ERmandOne','ERmany'),
    ('r18','payments','payment_evidence','evidenced by','ERmandOne','ERmany'),
    ('r19','bookings','invoices','generates','ERmandOne','ERmany'),
    ('r20','users','notifications','receives','ERmandOne','ERmany'),
    ('r21','bookings','notifications','triggers','ERmandOne','ERmany'),
    ('r22','bookings','email_logs','logs','ERmandOne','ERmany'),
]

cells = []
for args in E:
    cells.append(ent(*args))
for args in R:
    cells.append(rel(*args))

title_val = (
    '&lt;b style=&quot;font-size:18px;&quot;&gt;'
    'Entity-Relationship Diagram (ERD) &#8211; GLOW-Safari'
    '&lt;/b&gt;&lt;br/&gt;'
    '&lt;i style=&quot;font-size:12px;color:#555;&quot;&gt;'
    'A Web-Based Glamping and Wildlife Safari Trip Management System | '
    'MIT 32046 Software Development Project'
    '&lt;/i&gt;'
)
cells.append(
    '<mxCell id="erd_title" value="' + title_val + '" '
    'style="text;html=1;strokeColor=none;fillColor=none;align=center;verticalAlign=middle;'
    'whiteSpace=wrap;rounded=0;fontSize=14;" vertex="1" parent="1">'
    '<mxGeometry x="700" y="12" width="850" height="58" as="geometry"/></mxCell>'
)

legend_rows = [
    ('lg_c','&#9632; Core Business Entity','#6c8ebf',28),
    ('lg_r','&#9632; Reference / Lookup Entity','#82b366',52),
    ('lg_j','&#9632; Junction / Bridge Table','#d79b00',76),
    ('lg_s','&#9632; Supporting / Audit Table','#666666',100),
    ('lg_k','PK = Primary Key | FK = Foreign Key','#000000',124),
]
cells.append(
    '<mxCell id="leg" value="Legend" '
    'style="swimlane;fontStyle=1;align=center;startSize=25;fillColor=#f9f9f9;strokeColor=#333333;fontSize=12;" '
    'vertex="1" parent="1"><mxGeometry x="50" y="800" width="255" height="152" as="geometry"/></mxCell>'
)
for lgid, lgval, lgcolor, lgy in legend_rows:
    cells.append(
        '<mxCell id="' + lgid + '" value="' + lgval + '" '
        'style="text;html=1;align=left;fontSize=11;strokeColor=none;fillColor=none;fontColor=' + lgcolor + ';" '
        'vertex="1" parent="leg" connectable="0">'
        '<mxGeometry x="8" y="' + str(lgy) + '" width="239" height="22" as="geometry"/></mxCell>'
    )

header = (
    '<?xml version="1.0" encoding="UTF-8"?>\n'
    '<mxfile host="app.diagrams.net" modified="2026-08-30T07:00:00.000Z" '
    'agent="Mozilla/5.0" version="21.0.0" type="device">\n'
    '  <diagram id="erd_glowsafari" name="ERD - GLOW-Safari">\n'
    '    <mxGraphModel dx="2000" dy="1200" grid="1" gridSize="10" guides="1" '
    'tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" '
    'pageWidth="2200" pageHeight="1000" background="#ffffff" math="0" shadow="0">\n'
    '      <root>\n'
    '        <mxCell id="0" />\n'
    '        <mxCell id="1" parent="0" />\n'
)
footer = '\n      </root>\n    </mxGraphModel>\n  </diagram>\n</mxfile>'

content = header + '\n'.join(cells) + footer
with open('docs/diagrams/erd_glowsafari.drawio', 'w', encoding='utf-8') as f:
    f.write(content)

print('ERD_SUCCESS')
