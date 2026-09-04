import os, html as H
os.makedirs('docs/diagrams', exist_ok=True)

def actor(aid, name, x, y):
    return ('<mxCell id="' + aid + '" value="' + H.escape(name) + '" '
        'style="shape=mxgraph.uml.actor;whiteSpace=wrap;html=1;align=center;'
        'verticalLabelPosition=bottom;verticalAlign=top;fontSize=11;fontStyle=1;fillColor=#000000;strokeColor=#000000;" '
        'vertex="1" parent="1"><mxGeometry x="' + str(x) + '" y="' + str(y) + '" width="40" height="60" as="geometry"/></mxCell>')

def uc(uid, code, name, x, y, fc, sc, w=170, h=46):
    val = '&lt;b&gt;' + code + '&lt;/b&gt;&lt;br/&gt;' + H.escape(name)
    return ('<mxCell id="' + uid + '" value="' + val + '" '
        'style="ellipse;whiteSpace=wrap;html=1;fontSize=10;align=center;fillColor=' + fc + ';strokeColor=' + sc + ';strokeWidth=1.5;" '
        'vertex="1" parent="1"><mxGeometry x="' + str(x) + '" y="' + str(y) + '" width="' + str(w) + '" height="' + str(h) + '" as="geometry"/></mxCell>')

def line(eid, src, tgt):
    return ('<mxCell id="' + eid + '" value="" style="endArrow=none;html=1;strokeWidth=1;" '
        'edge="1" parent="1" source="' + src + '" target="' + tgt + '">'
        '<mxGeometry relative="1" as="geometry"/></mxCell>')

def inc(eid, src, tgt):
    return ('<mxCell id="' + eid + '" value="&lt;&lt;include&gt;&gt;" '
        'style="dashed=1;endArrow=open;endFill=0;html=1;fontSize=9;strokeWidth=1;" '
        'edge="1" parent="1" source="' + src + '" target="' + tgt + '">'
        '<mxGeometry relative="1" as="geometry"/></mxCell>')

def ext(eid, src, tgt):
    return ('<mxCell id="' + eid + '" value="&lt;&lt;extend&gt;&gt;" '
        'style="dashed=1;endArrow=open;endFill=0;html=1;fontSize=9;strokeWidth=1;" '
        'edge="1" parent="1" source="' + src + '" target="' + tgt + '">'
        '<mxGeometry relative="1" as="geometry"/></mxCell>')

def rect(rid, label, x, y, w, h, fill='none', stroke='#333333', sw=2, va='top', fsize=14, dashed=False):
    d = 'dashed=1;' if dashed else ''
    return ('<mxCell id="' + rid + '" value="' + H.escape(label) + '" '
        'style="rounded=0;whiteSpace=wrap;html=1;verticalAlign=' + va + ';fontSize=' + str(fsize) + ';fontStyle=1;'
        'fillColor=' + fill + ';strokeColor=' + stroke + ';strokeWidth=' + str(sw) + ';' + d + '" '
        'vertex="1" parent="1"><mxGeometry x="' + str(x) + '" y="' + str(y) + '" width="' + str(w) + '" height="' + str(h) + '" as="geometry"/></mxCell>')

def note_lbl(nid, text, x, y, w, fill, stroke):
    return ('<mxCell id="' + nid + '" value="' + H.escape(text) + '" '
        'style="text;html=1;strokeColor=' + stroke + ';fillColor=' + fill + ';align=center;verticalAlign=middle;'
        'whiteSpace=wrap;rounded=1;arcSize=50;fontStyle=1;fontSize=10;" '
        'vertex="1" parent="1"><mxGeometry x="' + str(x) + '" y="' + str(y) + '" width="' + str(w) + '" height="22" as="geometry"/></mxCell>')

C = []

# ===== TITLE =====
C.append('<mxCell id="title" '
    'value="&lt;b style=&quot;font-size:16px;&quot;&gt;Use Case Diagram &amp;#8212; Web Based Glamping &amp;amp; Wildlife Safari Trip Management System&lt;/b&gt;" '
    'style="text;html=1;strokeColor=none;fillColor=none;align=center;verticalAlign=middle;fontStyle=0;fontSize=13;" '
    'vertex="1" parent="1"><mxGeometry x="120" y="10" width="1450" height="42" as="geometry"/></mxCell>')

# ===== SYSTEM BOUNDARY =====
C.append(rect('sys', 'Glamping & Safari Trip Management System', 115, 58, 1455, 1010))

# ===== EXTERNAL BOUNDARY =====
C.append(rect('ext', '&lt;&lt;external system&gt;&gt;\nEmail Service', 1590, 720, 200, 80,
    fill='#f5f5f5', stroke='#888888', sw=1, va='middle', fsize=10, dashed=True))

# ===== COLORS =====
BLU = ('#bfdbfe', '#1d4ed8')   # Customer
GRN = ('#bbf7d0', '#15803d')   # Front Office
YEL = ('#fde68a', '#b45309')   # Finance
PUR = ('#ddd6fe', '#6d28d9')   # Operations
RED = ('#fecaca', '#b91c1c')   # Admin

# ===== ACTORS =====
C.append(actor('a_cust', 'Customer', 42, 195))
C.append(actor('a_fo',   'Front Office\nOfficer (FOO)', 42, 530))
C.append(actor('a_fin',  'Finance\nOfficer', 42, 740))
C.append(actor('a_ops',  'Operations\nCoordinator', 42, 960))
C.append(actor('a_adm',  'System\nAdministrator', 1640, 540))

# ===== CUSTOMER USE CASES  (col x=148, w=173) =====
cuc = [
    ('uc01','UC-01','Register Account',82),
    ('uc02','UC-02','Login / Logout',136),
    ('uc03','UC-03','Search Available\nAccommodation',190),
    ('uc04','UC-04','Make a Booking',260),
    ('uc06','UC-06','View Booking\nHistory',390),
    ('uc07','UC-07','Cancel Booking',444),
    ('uc08','UC-08','Download Invoice',498),
]
for uid, code, name, y in cuc:
    C.append(uc(uid, code, name, 148, y, *BLU))

# UC-04 sub (extend/include) in center-left col x=400
C.append(uc('uc05',  'UC-05', 'Upload\nPayment Slip',       398, 242, *BLU, w=160, h=46))
C.append(uc('uc04a', 'UC-04a','Add Safari\nPackage',        398, 299, '#e0f2fe', '#0284c7', w=160, h=46))
C.append(uc('uc04b', 'UC-04b','Add Meal\nPlan',             398, 356, '#e0f2fe', '#0284c7', w=160, h=46))

# ===== FRONT OFFICE USE CASES  (col x=400) =====
fuc = [
    ('uc09','UC-09','Check-In\nGuest',     460),
    ('uc10','UC-10','Check-Out\nGuest',    516),
    ('uc11','UC-11','Create Walk-in\nBooking', 572),
    ('uc12','UC-12','Record Cash/Card\nPayment', 628),
    ('uc13','UC-13','View Arrivals &\nDepartures', 684),
]
for uid, code, name, y in fuc:
    C.append(uc(uid, code, name, 400, y, *GRN))

# ===== FINANCE USE CASES  (col x=400) =====
fnc = [
    ('uc14','UC-14','Review Pending\nPayments',  750),
    ('uc15','UC-15','Verify Payment\nSlip',      806),
    ('uc16','UC-16','Reject Payment\nSlip',      862),
    ('uc17','UC-17','Issue Refund',              918),
    ('uc18','UC-18','View Revenue\nReports',     974),
]
for uid, code, name, y in fnc:
    C.append(uc(uid, code, name, 400, y, *YEL))

# ===== OPERATIONS USE CASES  (col x=650) =====
opc = [
    ('uc19','UC-19','Assign Vehicle\nto Safari',    870),
    ('uc20','UC-20','Update Safari\nStatus',        926),
    ('uc21','UC-21','View Meal\nSchedule',          982),
    ('uc22','UC-22','View Daily\nSafari Report',    1038),
]
for uid, code, name, y in opc:
    C.append(uc(uid, code, name, 650, y, *PUR))

# ===== SYSTEM ADMIN USE CASES  (col x=1275) =====
adc = [
    ('uc23','UC-23','Manage Users',                300),
    ('uc24','UC-24','Manage Tent\nTypes & Tents',  356),
    ('uc25','UC-25','Manage Safari\nPackages',      412),
    ('uc26','UC-26','Manage Meal\nPlans',           468),
    ('uc27','UC-27','Manage\nPromotions',           524),
    ('uc28','UC-28','Manage Seasonal\nPricing',     580),
    ('uc29','UC-29','Configure System\nSettings',  636),
    ('uc30','UC-30','View & Manage\nAll Bookings', 692),
    ('uc31','UC-31','Verify / Reject\nPayments',   748),
    ('uc32','UC-32','Cancel Any\nBooking',          804),
]
for uid, code, name, y in adc:
    C.append(uc(uid, code, name, 1275, y, *RED))

# Shared email UC
C.append(uc('uc_em','UC-S1','Send Email\nNotification', 920, 752, '#f0fdf4', '#16a34a', w=160, h=46))

# ===== GROUP LABELS =====
C.append(note_lbl('gl_cust', 'Customer',            148, 65, 173, '#bfdbfe', '#1d4ed8'))
C.append(note_lbl('gl_sub',  'Booking Sub-Tasks',   398, 228, 160, '#e0f2fe', '#0284c7'))
C.append(note_lbl('gl_fo',   'Front Office',        400, 447, 173, '#bbf7d0', '#15803d'))
C.append(note_lbl('gl_fin',  'Finance',             400, 737, 173, '#fde68a', '#b45309'))
C.append(note_lbl('gl_ops',  'Operations',          650, 857, 173, '#ddd6fe', '#6d28d9'))
C.append(note_lbl('gl_adm',  'System Administration', 1275, 285, 173, '#fecaca', '#b91c1c'))
C.append(note_lbl('gl_em',   'System Trigger',      920, 739, 160, '#dcfce7', '#15803d'))

# ===== ACTOR ASSOCIATIONS =====
# Customer  
for uid in ['uc01','uc02','uc03','uc04','uc06','uc07','uc08']:
    C.append(line('ca_'+uid, 'a_cust', uid))

# Front Office (no login line to reduce clutter)
for uid in ['uc09','uc10','uc11','uc12','uc13']:
    C.append(line('fa_'+uid, 'a_fo', uid))

# Finance
for uid in ['uc14','uc15','uc16','uc17','uc18']:
    C.append(line('na_'+uid, 'a_fin', uid))

# Operations
for uid in ['uc19','uc20','uc21','uc22']:
    C.append(line('oa_'+uid, 'a_ops', uid))

# Admin (right side)
for uid in ['uc23','uc24','uc25','uc26','uc27','uc28','uc29','uc30','uc31','uc32']:
    C.append(line('aa_'+uid, 'a_adm', uid))

# Email actor ? shared UC
C.append(line('ea_em', 'ext', 'uc_em'))

# ===== INCLUDE / EXTEND =====
C.append(inc('in01', 'uc04', 'uc05'))
C.append(ext('ex01', 'uc04a', 'uc04'))
C.append(ext('ex02', 'uc04b', 'uc04'))
C.append(inc('in02', 'uc15', 'uc_em'))
C.append(inc('in03', 'uc16', 'uc_em'))
C.append(inc('in04', 'uc07', 'uc_em'))
C.append(inc('in05', 'uc10', 'uc_em'))

# ===== LEGEND =====
C.append(rect('leg', '', 128, 1078, 810, 80, fill='#f9f9f9', stroke='#333333', sw=1, va='top', fsize=12))
leg_items = [
    ('Stick figure = Actor (system user)',      130, 1082, '#000000'),
    ('Blue ellipse = Customer use case',        130, 1100, '#1d4ed8'),
    ('Green ellipse = Front Office use case',   130, 1118, '#15803d'),
    ('Yellow ellipse = Finance use case',       130, 1136, '#b45309'),
    ('Purple ellipse = Operations use case',    360, 1082, '#6d28d9'),
    ('Red ellipse = Admin use case',            360, 1100, '#b91c1c'),
    ('- - -> <<include>> = always triggered',   360, 1118, '#000000'),
    ('- - -> <<extend>>  = optional sub-flow',  360, 1136, '#000000'),
    ('Dashed box = External system (Email SMTP)', 620, 1082, '#444444'),
    ('Solid box = System boundary',             620, 1100, '#333333'),
    ('UC-XX prefix = Use Case identifier',      620, 1118, '#000000'),
    ('All staff must authenticate to access',   620, 1136, '#666666'),
]
for text, lx, ly, fc in leg_items:
    C.append('<mxCell id="l' + str(lx)+str(ly) + '" value="' + H.escape(text) + '" '
        'style="text;html=1;strokeColor=none;fillColor=none;align=left;fontSize=10;fontColor=' + fc + ';" '
        'vertex="1" parent="1"><mxGeometry x="' + str(lx) + '" y="' + str(ly) + '" width="230" height="16" as="geometry"/></mxCell>')

header = ('<?xml version="1.0" encoding="UTF-8"?>\n'
    '<mxfile host="app.diagrams.net" modified="2026-08-30T17:30:00.000Z" agent="Mozilla/5.0" version="21.0.0" type="device">\n'
    '  <diagram id="ucd2_glowsafari" name="Use Case Diagram v2">\n'
    '    <mxGraphModel dx="1600" dy="1200" grid="0" gridSize="10" guides="1" '
    'tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" '
    'pageWidth="1700" pageHeight="1200" background="#ffffff" math="0" shadow="0">\n'
    '      <root>\n        <mxCell id="0" />\n        <mxCell id="1" parent="0" />\n')
footer = '\n      </root>\n    </mxGraphModel>\n  </diagram>\n</mxfile>'

with open('docs/diagrams/use_case_diagram_v2_glowsafari.drawio', 'w', encoding='utf-8') as f:
    f.write(header + '\n'.join(C) + footer)
print('UCD_V2_SUCCESS')
