import os, html as H
os.makedirs('docs/diagrams', exist_ok=True)

RH = 15

def ev(t): return H.escape(str(t))

def cls(cid, name, stereo, attrs, meths, x, y, w, fill, stroke):
    AH = max(len(attrs)*RH+5, 12)
    MH = max(len(meths)*RH+5, 12)
    TH = 28+AH+MH
    st = ('&lt;&lt;'+ev(stereo)+'&gt;&gt;&lt;br/&gt;') if stereo else ''
    hdr = st+'&lt;b&gt;'+ev(name)+'&lt;/b&gt;'
    def ap(v,n,t=''):
        p = '+' if v=='pub' else ('#' if v=='prot' else '-')
        return ev(p+' '+n+(' : '+t if t else ''))
    def mp(v,s,_=''):
        p = '+' if v=='pub' else ('#' if v=='prot' else '-')
        return ev(p+' '+s)
    ah = '&lt;br/&gt;'.join([ap(*a) for a in attrs]) if attrs else ev('(none)')
    mh = '&lt;br/&gt;'.join([mp(*m) for m in meths]) if meths else ev('(none)')
    out = []
    out.append('<mxCell id="'+cid+'" value="'+hdr+'" style="swimlane;fontStyle=1;align=center;startSize=28;fillColor='+fill+';strokeColor='+stroke+';fontSize=11;" vertex="1" parent="1"><mxGeometry x="'+str(x)+'" y="'+str(y)+'" width="'+str(w)+'" height="'+str(TH)+'" as="geometry"/></mxCell>')
    out.append('<mxCell id="'+cid+'_a" value="'+ah+'" style="text;html=1;strokeColor='+stroke+';fillColor=none;align=left;verticalAlign=top;spacingLeft=4;overflow=hidden;fontSize=10;top=0;left=0;right=0;bottom=1;" vertex="1" parent="'+cid+'" connectable="0"><mxGeometry x="0" y="28" width="'+str(w)+'" height="'+str(AH)+'" as="geometry"/></mxCell>')
    out.append('<mxCell id="'+cid+'_m" value="'+mh+'" style="text;html=1;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;overflow=hidden;fontSize=10;" vertex="1" parent="'+cid+'" connectable="0"><mxGeometry x="0" y="'+str(28+AH)+'" width="'+str(w)+'" height="'+str(MH)+'" as="geometry"/></mxCell>')
    return '\n'.join(out)

def inh(eid,src,tgt):
    return '<mxCell id="'+eid+'" value="" style="endArrow=block;endFill=0;html=1;strokeWidth=1.5;" edge="1" parent="1" source="'+src+'" target="'+tgt+'"><mxGeometry relative="1" as="geometry"/></mxCell>'

def dep(eid,src,tgt,lbl=''):
    return '<mxCell id="'+eid+'" value="'+ev(lbl)+'" style="dashed=1;endArrow=open;endFill=0;html=1;fontSize=9;strokeWidth=1;strokeColor=#666666;" edge="1" parent="1" source="'+src+'" target="'+tgt+'"><mxGeometry relative="1" as="geometry"/></mxCell>'

def assoc(eid,src,tgt,lbl='',col='#333333'):
    return '<mxCell id="'+eid+'" value="'+ev(lbl)+'" style="endArrow=none;html=1;fontSize=9;fontStyle=2;strokeColor='+col+';strokeWidth=1;" edge="1" parent="1" source="'+src+'" target="'+tgt+'"><mxGeometry relative="1" as="geometry"/></mxCell>'

def band(bid,text,x,y,w,h,fill,stroke):
    return '<mxCell id="'+bid+'" value="'+ev(text)+'" style="rounded=0;whiteSpace=wrap;html=1;verticalAlign=top;fontSize=11;fontStyle=1;fillColor='+fill+';strokeColor='+stroke+';strokeWidth=1;opacity=20;" vertex="1" parent="1"><mxGeometry x="'+str(x)+'" y="'+str(y)+'" width="'+str(w)+'" height="'+str(h)+'" as="geometry"/></mxCell>'

def sticky(nid,text,x,y,w,h):
    return '<mxCell id="'+nid+'" value="'+ev(text)+'" style="shape=note;whiteSpace=wrap;html=1;fontSize=10;align=left;verticalAlign=top;fillColor=#fff2cc;strokeColor=#d6b656;spacingLeft=5;" vertex="1" parent="1"><mxGeometry x="'+str(x)+'" y="'+str(y)+'" width="'+str(w)+'" height="'+str(h)+'" as="geometry"/></mxCell>'

C = []
GRY=('#f5f5f5','#666666')
BLU=('#dae8fc','#6c8ebf')
GRN=('#d5e8d4','#82b366')
PUR=('#e1d5e7','#9673a6')

# TITLE
C.append('<mxCell id="ttl" value="&lt;b style=&quot;font-size:17px;&quot;&gt;Class Diagram &amp;#8212; GLOW-Safari Trip Management System&lt;/b&gt;&lt;br/&gt;&lt;i style=&quot;font-size:11px;color:#555;&quot;&gt;MIT 32046 | MVC Architecture: Core Framework &amp;rarr; Domain Models &amp;rarr; Services &amp;rarr; Controllers&lt;/i&gt;" style="text;html=1;strokeColor=none;fillColor=none;align=center;verticalAlign=middle;" vertex="1" parent="1"><mxGeometry x="80" y="10" width="1590" height="50" as="geometry"/></mxCell>')

# BANDS
C.append(band('b0','Core Framework',  48,  68,1646,215,'#fff2cc','#d6b656'))
C.append(band('b1','Domain Model Layer',48,300,1646,440,'#dae8fc','#6c8ebf'))
C.append(band('b2','Service Layer',   48, 758,1646,190,'#d5e8d4','#82b366'))
C.append(band('b3','Controller Layer',48, 963,1646,195,'#e1d5e7','#9673a6'))

# ===== ROW 1: CORE (y=75) =====
C.append(cls('DB','Database','final',
    [('pri','$instance','?self'),('pri','$pdo','PDO')],
    [('pub','instance() : self',''),('pub','query(sql,params) : PDOStatement',''),
     ('pub','fetch(sql,params) : ?array',''),('pub','fetchAll(sql,params) : array',''),
     ('pub','execute(sql,params) : int',''),('pub','lastInsertId() : string',''),
     ('pub','beginTransaction() : void',''),('pub','commit() : void',''),('pub','rollBack() : void','')],
    58,75,215,*GRY))

C.append(cls('Mdl','Model','abstract',
    [('prot','$table : string',''),('prot','$primaryKey : string',''),('prot','$fillable : array','')],
    [('pub','db() : Database',''),('pub','find(id) : ?array',''),
     ('pub','all(orderBy) : array',''),('pub','where(col,val) : array',''),
     ('pub','firstWhere(col,val) : ?array',''),('pub','create(data) : int',''),
     ('pub','update(id,data) : bool',''),('pub','delete(id) : bool','')],
    292,75,238,*GRY))

C.append(cls('Ctrl','Controller','abstract',
    [],
    [('prot','view(template,data) : void',''),('prot','redirect(path) : never',''),
     ('prot','back(fallback) : never',''),('prot','requireCsrf() : void','')],
    552,75,218,*GRY))

C.append(cls('Rtr','Router','final',
    [('pri','$routes : array','')],
    [('pub','get(pattern,handler,mw) : void',''),('pub','post(pattern,handler,mw) : void',''),
     ('pub','dispatch(method,uri) : void','')],
    792,75,218,*GRY))

C.append(cls('AMW','AuthMiddleware','final',
    [],
    [('pub','requireLogin() : void',''),('pub','requireGuest() : void','')],
    1032,75,205,*GRY))

C.append(cls('RMW','RoleMiddleware','final',
    [],
    [('pub','requireRole(roles) : void',''),('pub','requireAdmin() : void','')],
    1260,75,205,*GRY))

C.append(dep('d_md_db','Mdl','DB','uses'))
C.append(dep('d_rmw_amw','RMW','AMW','delegates'))

# ===== ROW 2: MODELS ? User group + Booking + Tent (y=308) =====
C.append(cls('User','User','extends Model',
    [('prot','$table','users')],
    [('pub','findByEmail(email) : ?array',''),('pub','withRole(id) : ?array',''),
     ('pub','allWithRoles(...) : array',''),('pub','countByRole() : array','')],
    58,308,212,*BLU))

C.append(cls('Role','Role','extends Model',
    [('prot','$table','roles')],
    [],
    288,308,175,*BLU))

C.append(cls('Customer','Customer','extends Model',
    [('prot','$table','customers')],
    [('pub','findByUserId(userId) : ?array','')],
    483,308,195,*BLU))

C.append(cls('Booking','Booking','extends Model',
    [('prot','$table','bookings'),('prot','$fillable','[booking_reference, user_id, tent_id ...]')],
    [('pub','withDetails(id) : ?array',''),('pub','forUser(userId,...) : array',''),
     ('pub','arrivalsToday() : array',''),('pub','departuresToday() : array',''),
     ('pub','inHouse() : array',''),('pub','search(query,limit) : array',''),
     ('pub','cleanupExpiredPreBookings() : int','')],
    700,308,260,*BLU))

C.append(cls('Tent','Tent','extends Model',
    [('prot','$table','tents')],
    [('pub','withType(id) : ?array',''),('pub','allWithTypeAndActiveBooking() : array',''),
     ('pub','statusCounts() : array','')],
    983,308,210,*BLU))

C.append(cls('TentType','TentType','extends Model',
    [('prot','$table','tent_types')],
    [],
    1215,308,195,*BLU))

C.append(cls('Promotion','Promotion','extends Model',
    [('prot','$table','promotions')],
    [('pub','findByCode(code) : ?array',''),('pub','validByCode(code,nights) : ?array','')],
    1432,308,210,*BLU))

# ===== ROW 3: MODELS ? Safari + Payment (y=510) =====
C.append(cls('Safari','Safari','extends Model',
    [('prot','$table','safaris')],
    [('pub','allForBooking(bkId) : array',''),('pub','pendingByDate() : array',''),
     ('pub','unassigned(limit) : array',''),('pub','scheduleForDate(date) : array','')],
    58,512,215,*BLU))

C.append(cls('SafariPkg','SafariPackage','extends Model',
    [('prot','$table','safari_packages')],
    [('pub','allWithSlot(orderBy,q) : array','')],
    295,512,215,*BLU))

C.append(cls('SafariAsgn','SafariAssignment','extends Model',
    [('prot','$table','safari_assignments')],
    [('pub','forSafari(safariId) : ?array','')],
    532,512,215,*BLU))

C.append(cls('Vehicle','Vehicle','extends Model',
    [('prot','$table','vehicles')],
    [],
    770,512,180,*BLU))

C.append(cls('Payment','Payment','extends Model',
    [('prot','$table','payments')],
    [('pub','allForBooking(bkId) : array',''),('pub','pendingWithEvidence() : array',''),
     ('pub','verifiedRevenue(from,to) : float',''),('pub','revenueThisMonth() : float','')],
    975,512,225,*BLU))

C.append(cls('Invoice','Invoice','extends Model',
    [('prot','$table','invoices')],
    [('pub','forBooking(bkId) : ?array',''),('pub','nextNumberForDate(date) : string','')],
    1225,512,205,*BLU))

C.append(cls('PayEvid','PaymentEvidence','extends Model',
    [('prot','$table','payment_evidence')],
    [],
    1455,512,193,*BLU))

# ===== ROW 4: MODELS ? Guest / Meal / Notification (y=655) =====
C.append(cls('Guest','Guest','extends Model',
    [('prot','$table','guests')],
    [],
    58,655,180,*BLU))

C.append(cls('BkGuest','BookingGuest','extends Model',
    [('prot','$table','booking_guests')],
    [('pub','allForBooking(bkId) : array','')],
    260,655,195,*BLU))

C.append(cls('MealPlan','MealPlan','extends Model',
    [('prot','$table','meal_plans')],
    [('pub','allWithMealTime(...) : array','')],
    478,655,195,*BLU))

C.append(cls('BkMeal','BookingMeal','extends Model',
    [('prot','$table','booking_meals')],
    [('pub','allForBooking(bkId) : array',''),('pub','serviceSchedule(...) : array','')],
    696,655,205,*BLU))

C.append(cls('Notif','Notification','extends Model',
    [('prot','$table','notifications')],
    [('pub','unreadCount(userId) : int',''),('pub','latestForUser(userId) : array',''),
     ('pub','markAsRead(id,userId) : void','')],
    925,655,215,*BLU))

C.append(cls('SeasonPrc','SeasonalPricing','extends Model',
    [('prot','$table','seasonal_pricing')],
    [('pub','forDate(date) : ?array','')],
    1165,655,210,*BLU))

C.append(cls('ELog','EmailLog','extends Model',
    [('prot','$table','email_logs')],
    [('pub','hasSent(bkId,type) : bool',''),('pub','record(...) : int','')],
    1400,655,200,*BLU))

# INHERITANCE NOTE (avoids 21 arrows pointing to one class)
C.append(sticky('inh_note',
    'Inheritance Note:\nAll 22 classes in the Domain\nModel Layer extend App\\Core\\Model.\nAll 7 Controller classes extend\nApp\\Core\\Controller.',
    1620,650,168,90))

# Representative inheritance arrows
C.append(inh('inh_rep1','Booking','Mdl'))
C.append(inh('inh_rep2','BkCtrl','Ctrl'))

# ===== DOMAIN ASSOCIATIONS =====
C.append(assoc('as_u_r',  'User',    'Role',      '1 ?? 1'))
C.append(assoc('as_u_cu', 'Customer','User',       'profiles'))
C.append(assoc('as_bk_u', 'Booking', 'User',       '* placed-by 1'))
C.append(assoc('as_bk_t', 'Booking', 'Tent',       '* uses 1'))
C.append(assoc('as_t_tt', 'Tent',    'TentType',   '* is-type 1'))
C.append(assoc('as_bk_sf','Booking', 'Safari',     '1 includes 0..*'))
C.append(assoc('as_sf_sp','Safari',  'SafariPkg',  '* based-on 1'))
C.append(assoc('as_sf_sa','Safari',  'SafariAsgn', '1 assigned 0..1'))
C.append(assoc('as_sa_v', 'SafariAsgn','Vehicle',  '* uses 1'))
C.append(assoc('as_bk_p', 'Booking', 'Payment',    '1 has 1..*'))
C.append(assoc('as_p_pe', 'Payment', 'PayEvid',    '1 evidenced-by 0..1'))
C.append(assoc('as_bk_i', 'Booking', 'Invoice',    '1 generates 0..1'))
C.append(assoc('as_bk_bg','Booking', 'BkGuest',    '1 has 0..*'))
C.append(assoc('as_bg_g', 'BkGuest', 'Guest',      '* references 1'))
C.append(assoc('as_bk_bm','Booking', 'BkMeal',     '1 includes 0..*'))
C.append(assoc('as_bm_mp','BkMeal',  'MealPlan',   '* based-on 1'))
C.append(assoc('as_u_n',  'User',    'Notif',      '1 receives 0..*'))

# ===== ROW 5: SERVICES (y=765) =====
C.append(cls('BkSvc','BookingService','',
    [('pri','$pricing','PricingEngine'),('pri','$availability','AvailabilityEngine')],
    [('pub','createPreBooking(...) : int',''),('pub','confirmBooking(bkId,promo) : void',''),
     ('pub','uploadPaymentSlip(bkId,file) : array',''),('pub','walkInBooking(data) : array',''),
     ('pub','cancelBooking(bkId,reason,isCustomer) : void','')],
    58,768,255,*GRN))

C.append(cls('PriceSvc','PricingEngine','',
    [],
    [('pub','seasonalMultiplier(date) : float',''),('pub','calculateAccommodation(...) : float',''),
     ('pub','calculateSafari(pkgId,date,guests) : float',''),
     ('pub','calculateTotal(bkId) : array',''),('pub','applyPromotion(bkId,code) : bool','')],
    335,768,250,*GRN))

C.append(cls('AvailSvc','AvailabilityEngine','',
    [],
    [('pub','getAvailableTents(in,out) : array',''),
     ('pub','getAvailableTentTypes(in,out,guests) : array',''),
     ('pub','isTentAvailable(tentId,in,out) : bool','')],
    608,768,248,*GRN))

C.append(cls('RASvc','ResourceAllocationService','',
    [],
    [('pub','assignResources(bkId) : array',''),('pub','autoAssignSafari(safId) : array',''),
     ('pub','isVehicleFree(vehicleId,...) : bool',''),('pub','getBusyVehicleIds(...) : array','')],
    880,768,258,*GRN))

C.append(cls('EmailSvc','EmailService','',
    [],
    [('pub','sendBookingSubmitted(bkId) : bool',''),('pub','sendBookingConfirmed(bkId) : bool',''),
     ('pub','sendPaymentRejected(bkId,reason) : bool',''),
     ('pub','sendBookingCancelled(bkId) : bool',''),('pub','sendCheckinReminder(bkId) : bool','')],
    1162,768,250,*GRN))

C.append(cls('NotifSvc','NotificationService','',
    [],
    [('pub','notifyUser(userId,type,msg,bkId) : void',''),
     ('pub','notifyRole(role,type,msg,bkId) : void',''),
     ('pub','markAsRead(notifId) : void','')],
    1436,768,248,*GRN))

C.append(dep('d_bs_pe','BkSvc','PriceSvc','uses'))
C.append(dep('d_bs_ae','BkSvc','AvailSvc','uses'))
C.append(dep('d_bs_bk','BkSvc','Booking','manages'))
C.append(dep('d_ae_t', 'AvailSvc','Tent','queries'))
C.append(dep('d_pe_tt','PriceSvc','TentType','queries'))
C.append(dep('d_pe_sp','PriceSvc','SeasonPrc','queries'))
C.append(dep('d_ra_sa','RASvc','SafariAsgn','manages'))
C.append(dep('d_ra_v', 'RASvc','Vehicle','queries'))
C.append(dep('d_es_el','EmailSvc','ELog','records'))
C.append(dep('d_ns_n', 'NotifSvc','Notif','manages'))

# ===== ROW 6: CONTROLLERS (y=970) =====
C.append(cls('AuthCtrl','AuthController','extends Controller',
    [],
    [('pub','showLogin() : void',''),('pub','login() : void',''),
     ('pub','showRegister() : void',''),('pub','register() : void',''),('pub','logout() : void','')],
    58,972,215,*PUR))

C.append(cls('BkCtrl','BookingController','extends Controller',
    [('pri','$bookingService','BookingService'),('pri','$pricing','PricingEngine')],
    [('pub','dashboard() : void',''),('pub','step1()/postStep1() : void',''),
     ('pub','step5()/postStep5() : void',''),('pub','cancel(id) : void',''),('pub','invoice(id) : void','')],
    296,972,235,*PUR))

C.append(cls('FoCtrl','FrontOfficeController','extends Controller',
    [],
    [('pub','dashboard() : void',''),('pub','checkIn(id) : void',''),
     ('pub','checkOut(id) : void',''),('pub','walkInCreate() : void',''),
     ('pub','arrivals() : void',''),('pub','tentStatus() : void','')],
    556,972,220,*PUR))

C.append(cls('FinCtrl','FinanceController','extends Controller',
    [],
    [('pub','dashboard() : void',''),('pub','verify(id) : void',''),
     ('pub','reject(id) : void',''),('pub','refund() : void',''),('pub','reports() : void','')],
    802,972,215,*PUR))

C.append(cls('OpsCtrl','OpsCoordController','extends Controller',
    [],
    [('pub','dashboard() : void',''),('pub','assignSafari() : void',''),
     ('pub','vehicles() : void',''),('pub','meals() : void',''),('pub','dailyReport() : void','')],
    1043,972,215,*PUR))

C.append(cls('AdmCtrl','AdminController','extends Controller',
    [],
    [('pub','dashboard() : void',''),('pub','bookings() : void',''),
     ('pub','verifyPayment(id) : void',''),('pub','settings() : void',''),('pub','saveSettings() : void','')],
    1288,972,215,*PUR))

C.append(cls('AdminSubs','Admin Sub-Controllers','extends Controller',
    [],
    [('pub','UserController (CRUD)',''),('pub','TentTypeController (CRUD)',''),
     ('pub','TentController (CRUD)',''),('pub','SafariPackageController (CRUD)',''),
     ('pub','MealPlanController (CRUD)',''),('pub','PromotionController (CRUD)',''),
     ('pub','SeasonalPricingController (CRUD)','')],
    1528,972,158,*PUR))

C.append(dep('d_bkc_bs','BkCtrl','BkSvc','uses'))
C.append(dep('d_bkc_pe','BkCtrl','PriceSvc','uses'))
C.append(dep('d_foc_bs','FoCtrl','BkSvc','uses'))
C.append(dep('d_fic_p', 'FinCtrl','Payment','manages'))

# LEGEND
C.append('<mxCell id="leg" value="" style="rounded=0;whiteSpace=wrap;html=1;fillColor=#f9f9f9;strokeColor=#999999;" vertex="1" parent="1"><mxGeometry x="58" y="1178" width="1628" height="68" as="geometry"/></mxCell>')
items=[
    ('l1','Yellow band = Core Framework (Database, abstract Model, abstract Controller, Router, Middleware)',60,1181),
    ('l2','Blue band = Domain Model Layer ? 22 Active Record classes ? all extend App\\Core\\Model',60,1199),
    ('l3','Green band = Service Layer ? 6 business logic orchestrators',60,1217),
    ('l4','Purple band = Controller Layer ? 7 HTTP controllers ? all extend App\\Core\\Controller',60,1235),
    ('l5','+ public  |  # protected  |  - private  (UML visibility)',920,1181),
    ('l6','Open triangle (---|>) = Inheritance (representative arrows shown ? see note)',920,1199),
    ('l7','Dashed arrow (- - >) = Dependency (uses / manages / queries)',920,1217),
    ('l8','Solid line  = Association with cardinality label',920,1235),
]
for lid,text,lx,ly in items:
    C.append('<mxCell id="'+lid+'" value="'+ev(text)+'" style="text;html=1;strokeColor=none;fillColor=none;align=left;fontSize=10;" vertex="1" parent="1"><mxGeometry x="'+str(lx)+'" y="'+str(ly)+'" width="855" height="16" as="geometry"/></mxCell>')

hdr=('<?xml version="1.0" encoding="UTF-8"?>\n'
    '<mxfile host="app.diagrams.net" modified="2026-08-30T18:10:00.000Z" agent="Mozilla/5.0" version="21.0.0" type="device">\n'
    '  <diagram id="cd_v3_glowsafari" name="Class Diagram v3">\n'
    '    <mxGraphModel dx="2000" dy="1500" grid="0" gridSize="10" guides="1" '
    'tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" '
    'pageWidth="1750" pageHeight="1300" background="#ffffff" math="0" shadow="0">\n'
    '      <root>\n        <mxCell id="0" />\n        <mxCell id="1" parent="0" />\n')
ftr='\n      </root>\n    </mxGraphModel>\n  </diagram>\n</mxfile>'

with open('docs/diagrams/class_diagram_v3_glowsafari.drawio','w',encoding='utf-8') as f:
    f.write(hdr+'\n'.join(C)+ftr)
print('CD_V3_SUCCESS')
