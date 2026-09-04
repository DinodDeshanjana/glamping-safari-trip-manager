import os, html as H
os.makedirs('docs/diagrams', exist_ok=True)

RH = 15  # row height per attribute/method line

def ev(t):
    return H.escape(str(t))

def cls(cid, name, stereo, attrs, meths, x, y, w, fill, stroke):
    AH = max(len(attrs)*RH + 5, 14)
    MH = max(len(meths)*RH + 5, 14)
    TH = 28 + AH + MH
    st = ('&lt;&lt;' + ev(stereo) + '&gt;&gt;&lt;br/&gt;') if stereo else ''
    hdr = st + '&lt;b&gt;' + ev(name) + '&lt;/b&gt;'
    def ap(v, n, t=''):
        p = '+' if v=='pub' else ('#' if v=='prot' else '-')
        return ev(p+' '+n+(' : '+t if t else ''))
    def mp(v, s, _=""):
        p = '+' if v=='pub' else ('#' if v=='prot' else '-')
        return ev(p+' '+s)
    ah = '&lt;br/&gt;'.join([ap(*a) for a in attrs]) if attrs else ev('(none)')
    mh = '&lt;br/&gt;'.join([mp(*m) for m in meths]) if meths else ev('(none)')
    out = []
    out.append('<mxCell id="'+cid+'" value="'+hdr+'" style="swimlane;fontStyle=1;align=center;startSize=28;fillColor='+fill+';strokeColor='+stroke+';fontSize=11;" vertex="1" parent="1"><mxGeometry x="'+str(x)+'" y="'+str(y)+'" width="'+str(w)+'" height="'+str(TH)+'" as="geometry"/></mxCell>')
    out.append('<mxCell id="'+cid+'_a" value="'+ah+'" style="text;html=1;strokeColor='+stroke+';fillColor=none;align=left;verticalAlign=top;spacingLeft=4;overflow=hidden;fontSize=10;top=0;left=0;right=0;bottom=1;" vertex="1" parent="'+cid+'" connectable="0"><mxGeometry x="0" y="28" width="'+str(w)+'" height="'+str(AH)+'" as="geometry"/></mxCell>')
    out.append('<mxCell id="'+cid+'_m" value="'+mh+'" style="text;html=1;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;overflow=hidden;fontSize=10;" vertex="1" parent="'+cid+'" connectable="0"><mxGeometry x="0" y="'+str(28+AH)+'" width="'+str(w)+'" height="'+str(MH)+'" as="geometry"/></mxCell>')
    return '\n'.join(out)

def inh(eid, src, tgt):
    return '<mxCell id="'+eid+'" value="" style="endArrow=block;endFill=0;html=1;strokeWidth=1.5;exitX=0.5;exitY=0;exitDx=0;exitDy=0;entryX=0.5;entryY=1;entryDx=0;entryDy=0;" edge="1" parent="1" source="'+src+'" target="'+tgt+'"><mxGeometry relative="1" as="geometry"/></mxCell>'

def dep(eid, src, tgt, lbl='uses'):
    return '<mxCell id="'+eid+'" value="'+ev(lbl)+'" style="dashed=1;endArrow=open;endFill=0;html=1;fontSize=9;strokeWidth=1;" edge="1" parent="1" source="'+src+'" target="'+tgt+'"><mxGeometry relative="1" as="geometry"/></mxCell>'

def assoc(eid, src, tgt, lbl=''):
    return '<mxCell id="'+eid+'" value="'+ev(lbl)+'" style="endArrow=none;html=1;fontSize=9;" edge="1" parent="1" source="'+src+'" target="'+tgt+'"><mxGeometry relative="1" as="geometry"/></mxCell>'

def band(bid, text, x, y, w, h, fill, stroke):
    return '<mxCell id="'+bid+'" value="'+ev(text)+'" style="rounded=0;whiteSpace=wrap;html=1;verticalAlign=top;fontSize=11;fontStyle=1;fillColor='+fill+';strokeColor='+stroke+';strokeWidth=1;opacity=25;" vertex="1" parent="1"><mxGeometry x="'+str(x)+'" y="'+str(y)+'" width="'+str(w)+'" height="'+str(h)+'" as="geometry"/></mxCell>'

C = []

# TITLE
C.append('<mxCell id="ttl" value="&lt;b style=&quot;font-size:17px;&quot;&gt;Class Diagram &amp;#8212; GLOW-Safari Trip Management System&lt;/b&gt;&lt;br/&gt;&lt;i style=&quot;font-size:11px;color:#555;&quot;&gt;MIT 32046 Software Development Project | App\\Core + App\\Models + App\\Services + App\\Controllers&lt;/i&gt;" style="text;html=1;strokeColor=none;fillColor=none;align=center;verticalAlign=middle;" vertex="1" parent="1"><mxGeometry x="80" y="10" width="1570" height="52" as="geometry"/></mxCell>')

# ===== COLOUR SCHEME =====
GRY = ('#f5f5f5','#666666')
BLU = ('#dae8fc','#6c8ebf')
GRN = ('#d5e8d4','#82b366')
PUR = ('#e1d5e7','#9673a6')
ORG = ('#ffe6cc','#d79b00')

# ===== BAND BACKGROUNDS =====
C.append(band('b0','Core Framework Layer',  45, 66, 1620, 228, '#fff2cc','#d6b656'))
C.append(band('b1','Model Layer',           45, 310, 1620, 430, '#dae8fc','#6c8ebf'))
C.append(band('b2','Service Layer',         45, 756, 1620, 210, '#d5e8d4','#82b366'))
C.append(band('b3','Controller Layer',      45, 982, 1620, 210, '#e1d5e7','#9673a6'))

# ===========================================================
# ROW 1  y=78   CORE FRAMEWORK
# ===========================================================
C.append(cls('Database','Database','final class',
    [('pri','$instance','?self'), ('pri','$pdo','PDO')],
    [('pub','instance() : self',''), ('pub','query(sql,params) : PDOStatement',''),
     ('pub','fetch(sql,params) : ?array',''), ('pub','fetchAll(sql,params) : array',''),
     ('pub','execute(sql,params) : int',''), ('pub','lastInsertId() : string',''),
     ('pub','beginTransaction() : void',''), ('pub','commit() : void',''), ('pub','rollBack() : void','')],
    55, 78, 215, *GRY))

C.append(cls('Model','Model','abstract class',
    [('prot','$table : string',''), ('prot','$primaryKey : string',''), ('prot','$fillable : array','')],
    [('pub','db() : Database',''), ('pub','find(id) : ?array',''),
     ('pub','all(orderBy) : array',''), ('pub','where(col,val) : array',''),
     ('pub','firstWhere(col,val) : ?array',''), ('pub','create(data) : int',''),
     ('pub','update(id,data) : bool',''), ('pub','delete(id) : bool','')],
    285, 78, 225, *GRY))

C.append(cls('Controller','Controller','abstract class',
    [],
    [('prot','view(template,data) : void',''), ('prot','redirect(path) : never',''),
     ('prot','back(fallback) : never',''), ('prot','requireCsrf() : void','')],
    525, 78, 215, *GRY))

C.append(cls('Router','Router','final class',
    [('pri','$routes : array','')],
    [('pub','get(pattern,handler,mw) : void',''), ('pub','post(pattern,handler,mw) : void',''),
     ('pub','dispatch(method,uri) : void','')],
    755, 78, 215, *GRY))

C.append(cls('AuthMW','AuthMiddleware','final class',
    [],
    [('pub','requireLogin() : void',''), ('pub','requireGuest() : void','')],
    985, 78, 200, *GRY))

C.append(cls('RoleMW','RoleMiddleware','final class',
    [],
    [('pub','requireRole(roles) : void',''), ('pub','requireAdmin() : void','')],
    1200, 78, 200, *GRY))

# ===========================================================
# ROW 2  y=318   MODELS  ?  User / Auth / Core Booking
# ===========================================================
C.append(cls('User','User','',
    [('prot','$table','users')],
    [('pub','findByEmail(email) : ?array',''), ('pub','withRole(id) : ?array',''),
     ('pub','allWithRoles(...) : array',''), ('pub','countByRole() : array','')],
    55, 318, 200, *BLU))

C.append(cls('Role','Role','',
    [('prot','$table','roles')],
    [],
    270, 318, 165, *BLU))

C.append(cls('Customer','Customer','',
    [('prot','$table','customers')],
    [('pub','findByUserId(userId) : ?array','')],
    450, 318, 190, *BLU))

C.append(cls('Booking','Booking','',
    [('prot','$table','bookings')],
    [('pub','withDetails(id) : ?array',''), ('pub','forUser(userId,...) : array',''),
     ('pub','arrivalsToday() : array',''), ('pub','inHouse() : array',''),
     ('pub','search(query,limit) : array',''), ('pub','cleanupExpiredPreBookings() : int','')],
    655, 318, 240, *BLU))

C.append(cls('Tent','Tent','',
    [('prot','$table','tents')],
    [('pub','withType(id) : ?array',''), ('pub','allWithTypeAndActiveBooking() : array',''),
     ('pub','statusCounts() : array','')],
    910, 318, 200, *BLU))

C.append(cls('TentType','TentType','',
    [('prot','$table','tent_types')],
    [],
    1125, 318, 190, *BLU))

C.append(cls('Promotion','Promotion','',
    [('prot','$table','promotions')],
    [('pub','findByCode(code) : ?array',''), ('pub','validByCode(code,nights,date) : ?array','')],
    1330, 318, 210, *BLU))

# ===========================================================
# ROW 3  y=488   MODELS  ?  Safari / Guest / Meal / Payment
# ===========================================================
C.append(cls('Safari','Safari','',
    [('prot','$table','safaris')],
    [('pub','allForBooking(bkId) : array',''), ('pub','pendingByDate() : array',''),
     ('pub','unassigned(limit) : array',''), ('pub','scheduleForDate(date) : array','')],
    55, 488, 205, *BLU))

C.append(cls('SafariPackage','SafariPackage','',
    [('prot','$table','safari_packages')],
    [('pub','allWithSlot(orderBy,q) : array','')],
    275, 488, 200, *BLU))

C.append(cls('SafariAssignment','SafariAssignment','',
    [('prot','$table','safari_assignments')],
    [('pub','forSafari(safariId) : ?array','')],
    490, 488, 200, *BLU))

C.append(cls('Vehicle','Vehicle','',
    [('prot','$table','vehicles')],
    [],
    705, 488, 175, *BLU))

C.append(cls('Guest','Guest','',
    [('prot','$table','guests')],
    [],
    895, 488, 175, *BLU))

C.append(cls('MealPlan','MealPlan','',
    [('prot','$table','meal_plans')],
    [('pub','allWithMealTime(orderBy,q) : array','')],
    1085, 488, 200, *BLU))

C.append(cls('Payment','Payment','',
    [('prot','$table','payments')],
    [('pub','allForBooking(bkId) : array',''), ('pub','pendingWithEvidence() : array',''),
     ('pub','verifiedRevenue(from,to) : float',''), ('pub','revenueThisMonth() : float','')],
    1300, 488, 210, *BLU))

# ===========================================================
# ROW 4  y=648  MODELS  ? Invoice / Notification / BookingGuest / SeasonalPricing
# ===========================================================
C.append(cls('Invoice','Invoice','',
    [('prot','$table','invoices')],
    [('pub','forBooking(bkId) : ?array',''), ('pub','nextNumberForDate(date) : string','')],
    55, 648, 200, *BLU))

C.append(cls('Notification','Notification','',
    [('prot','$table','notifications')],
    [('pub','unreadCount(userId) : int',''), ('pub','latestForUser(userId) : array',''),
     ('pub','markAsRead(id,userId) : void',''), ('pub','markAllAsRead(userId) : void','')],
    270, 648, 215, *BLU))

C.append(cls('PaymentEvidence','PaymentEvidence','',
    [('prot','$table','payment_evidence')],
    [],
    500, 648, 200, *BLU))

C.append(cls('BookingGuest','BookingGuest','',
    [('prot','$table','booking_guests')],
    [('pub','allForBooking(bkId) : array','')],
    715, 648, 195, *BLU))

C.append(cls('BookingMeal','BookingMeal','',
    [('prot','$table','booking_meals')],
    [('pub','allForBooking(bkId) : array',''), ('pub','serviceSchedule(...) : array','')],
    925, 648, 200, *BLU))

C.append(cls('SeasonalPricing','SeasonalPricing','',
    [('prot','$table','seasonal_pricing')],
    [('pub','forDate(date) : ?array','')],
    1140, 648, 200, *BLU))

C.append(cls('EmailLog','EmailLog','',
    [('prot','$table','email_logs')],
    [('pub','hasSent(bkId,type) : bool',''), ('pub','record(bkId,email,type,subject) : int','')],
    1355, 648, 210, *BLU))

# ===========================================================
# ROW 5  y=764  SERVICE LAYER
# ===========================================================
C.append(cls('BookingService','BookingService','',
    [('pri','$pricing','PricingEngine'), ('pri','$availability','AvailabilityEngine')],
    [('pub','createPreBooking(...) : int',''), ('pub','confirmBooking(bkId,promo) : void',''),
     ('pub','uploadPaymentSlip(bkId,file) : array',''), ('pub','walkInBooking(data) : array',''),
     ('pub','cancelBooking(bkId,reason,isCustomer) : void','')],
    55, 764, 255, *GRN))

C.append(cls('PricingEngine','PricingEngine','',
    [],
    [('pub','seasonalMultiplier(date) : float',''), ('pub','calculateAccommodation(...) : float',''),
     ('pub','calculateSafari(pkgId,date,guests) : float',''), ('pub','calculateTotal(bkId) : array',''),
     ('pub','applyPromotion(bkId,code) : bool','')],
    325, 764, 240, *GRN))

C.append(cls('AvailabilityEngine','AvailabilityEngine','',
    [],
    [('pub','getAvailableTents(in,out) : array',''), ('pub','getAvailableTentTypes(...) : array',''),
     ('pub','isTentAvailable(tentId,in,out) : bool','')],
    580, 764, 235, *GRN))

C.append(cls('ResourceAllocationService','ResourceAllocationService','',
    [],
    [('pub','assignResources(bkId) : array',''), ('pub','autoAssignSafari(safId) : array',''),
     ('pub','isVehicleFree(vehicleId,...) : bool',''), ('pub','getBusyVehicleIds(...) : array','')],
    830, 764, 255, *GRN))

C.append(cls('EmailService','EmailService','',
    [],
    [('pub','sendBookingSubmitted(bkId) : bool',''), ('pub','sendBookingConfirmed(bkId) : bool',''),
     ('pub','sendPaymentRejected(bkId,reason) : bool',''), ('pub','sendBookingCancelled(bkId) : bool',''),
     ('pub','sendCheckinReminder(bkId) : bool','')],
    1100, 764, 235, *GRN))

C.append(cls('NotificationService','NotificationService','',
    [],
    [('pub','notifyUser(userId,type,msg,bkId) : void',''),
     ('pub','notifyRole(role,type,msg,bkId) : void',''),
     ('pub','markAsRead(notifId) : void','')],
    1350, 764, 250, *GRN))

# ===========================================================
# ROW 6  y=990  CONTROLLER LAYER
# ===========================================================
C.append(cls('AuthCtrl','AuthController','',
    [],
    [('pub','showLogin() : void',''), ('pub','login() : void',''),
     ('pub','showRegister() : void',''), ('pub','register() : void',''), ('pub','logout() : void','')],
    55, 990, 200, *PUR))

C.append(cls('BkCtrl','BookingController','Customer',
    [('pri','$bookingService','BookingService'), ('pri','$pricing','PricingEngine')],
    [('pub','dashboard() : void',''), ('pub','step1/postStep1() : void',''),
     ('pub','step5/postStep5() : void',''), ('pub','cancel(id) : void',''), ('pub','invoice(id) : void','')],
    270, 990, 215, *PUR))

C.append(cls('FoCtrl','FrontOfficeController','Staff',
    [],
    [('pub','dashboard() : void',''), ('pub','checkIn(id) : void',''),
     ('pub','checkOut(id) : void',''), ('pub','walkInCreate() : void',''),
     ('pub','arrivals() : void',''), ('pub','tentStatus() : void','')],
    500, 990, 205, *PUR))

C.append(cls('FinCtrl','FinanceController','Staff',
    [],
    [('pub','dashboard() : void',''), ('pub','verify(id) : void',''),
     ('pub','reject(id) : void',''), ('pub','refund() : void',''), ('pub','reports() : void','')],
    720, 990, 200, *PUR))

C.append(cls('OpsCtrl','OpsCoordController','Staff',
    [],
    [('pub','dashboard() : void',''), ('pub','assignSafari() : void',''),
     ('pub','vehicles() : void',''), ('pub','meals() : void',''),
     ('pub','dailyReport() : void','')],
    935, 990, 210, *PUR))

C.append(cls('AdmCtrl','AdminController','Admin',
    [],
    [('pub','dashboard() : void',''), ('pub','bookings() : void',''),
     ('pub','verifyPayment(id) : void',''), ('pub','settings() : void',''),
     ('pub','saveSettings() : void','')],
    1160, 990, 210, *PUR))

C.append(cls('AdmSubCtrl','Admin Sub-Controllers','Admin',
    [],
    [('pub','UserController ? Manage Users (CRUD)',''),
     ('pub','TentTypeController ? Manage Tent Types (CRUD)',''),
     ('pub','TentController ? Manage Tents (CRUD)',''),
     ('pub','SafariPackageController ? Manage Packages (CRUD)',''),
     ('pub','MealPlanController ? Manage Meal Plans (CRUD)',''),
     ('pub','PromotionController ? Manage Promotions (CRUD)',''),
     ('pub','SeasonalPricingController ? Manage Pricing (CRUD)','')],
    1385, 990, 250, *PUR))

# ===========================================================
# INHERITANCE RELATIONSHIPS  (child ? parent)
# ===========================================================
# Models ? Model
for m in ['User','Role','Customer','Booking','Tent','TentType','Promotion',
          'Safari','SafariPackage','SafariAssignment','Vehicle','Guest','MealPlan','Payment',
          'Invoice','Notification','PaymentEvidence','BookingGuest','BookingMeal',
          'SeasonalPricing','EmailLog']:
    C.append(inh('ih_'+m, m, 'Model'))

# Controllers ? Controller
for c in ['AuthCtrl','BkCtrl','FoCtrl','FinCtrl','OpsCtrl','AdmCtrl','AdmSubCtrl']:
    C.append(inh('ih_'+c, c, 'Controller'))

# Model ? Database
C.append(dep('d_md_db', 'Model', 'Database', 'uses'))
# RoleMiddleware ? AuthMiddleware
C.append(dep('d_rm_am', 'RoleMW', 'AuthMW', 'delegates'))

# ===========================================================
# SERVICE DEPENDENCIES
# ===========================================================
C.append(dep('d_bs_pe', 'BookingService', 'PricingEngine', 'uses'))
C.append(dep('d_bs_ae', 'BookingService', 'AvailabilityEngine', 'uses'))
C.append(dep('d_bs_bk', 'BookingService', 'Booking', 'manages'))
C.append(dep('d_pe_tt', 'PricingEngine', 'TentType', 'reads'))
C.append(dep('d_pe_sp', 'PricingEngine', 'SeasonalPricing', 'reads'))
C.append(dep('d_ae_t',  'AvailabilityEngine', 'Tent', 'reads'))
C.append(dep('d_ras_sa','ResourceAllocationService','SafariAssignment','manages'))
C.append(dep('d_ras_v', 'ResourceAllocationService','Vehicle','reads'))
C.append(dep('d_ns_n',  'NotificationService','Notification','manages'))
C.append(dep('d_es_el', 'EmailService','EmailLog','records'))

# Controller ? Service dependencies
C.append(dep('d_bkc_bs','BkCtrl','BookingService','uses'))
C.append(dep('d_bkc_pe','BkCtrl','PricingEngine','uses'))
C.append(dep('d_foc_bs','FoCtrl','BookingService','uses'))

# ===========================================================
# LEGEND
# ===========================================================
C.append('<mxCell id="leg" value="" style="rounded=0;whiteSpace=wrap;html=1;fillColor=#f9f9f9;strokeColor=#333333;strokeWidth=1;" vertex="1" parent="1"><mxGeometry x="55" y="1185" width="1380" height="68" as="geometry"/></mxCell>')
leg_rows = [
    ('l1','Yellow band = Core Framework (Database, Model, Controller, Router, Middleware)',57,1188),
    ('l2','Blue band = Model Layer ? Active Record model classes (all extend Model)',57,1206),
    ('l3','Green band = Service Layer ? Business logic orchestration',57,1224),
    ('l4','Purple band = Controller Layer ? HTTP request handlers (all extend Controller)',57,1242),
    ('l5','+ public  # protected  - private  (UML visibility prefix)',750,1188),
    ('l6','Open triangle (?|>) = Inheritance / Extends',750,1206),
    ('l7','Dashed open arrow (- - >) = Dependency / Uses',750,1224),
    ('l8','Note: Only key attributes and methods shown per class for clarity',750,1242),
]
for lid, text, lx, ly in leg_rows:
    C.append('<mxCell id="'+lid+'" value="'+ev(text)+'" style="text;html=1;strokeColor=none;fillColor=none;align=left;fontSize=10;" vertex="1" parent="1"><mxGeometry x="'+str(lx)+'" y="'+str(ly)+'" width="690" height="16" as="geometry"/></mxCell>')

# BUILD FILE
hdr = ('<?xml version="1.0" encoding="UTF-8"?>\n'
    '<mxfile host="app.diagrams.net" modified="2026-08-30T17:44:00.000Z" agent="Mozilla/5.0" version="21.0.0" type="device">\n'
    '  <diagram id="cd_v2_glowsafari" name="Class Diagram - GLOW-Safari">\n'
    '    <mxGraphModel dx="2000" dy="1400" grid="0" gridSize="10" guides="1" '
    'tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" '
    'pageWidth="1700" pageHeight="1280" background="#ffffff" math="0" shadow="0">\n'
    '      <root>\n        <mxCell id="0" />\n        <mxCell id="1" parent="0" />\n')
ftr = '\n      </root>\n    </mxGraphModel>\n  </diagram>\n</mxfile>'

with open('docs/diagrams/class_diagram_v2_glowsafari.drawio', 'w', encoding='utf-8') as f:
    f.write(hdr + '\n'.join(C) + ftr)
print('CD_V2_SUCCESS')

