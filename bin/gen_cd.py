import os, html as H
os.makedirs('docs/diagrams', exist_ok=True)

def cls(cid, name, stereotype, props, methods, x, y, w, fill, stroke):
    rows = []
    # stereotype + name header
    st = ('&lt;&lt;' + stereotype + '&gt;&gt;&lt;br/&gt;') if stereotype else ''
    hdr = st + '&lt;b&gt;' + H.escape(name) + '&lt;/b&gt;'
    rows.append('<mxCell id="' + cid + '" value="' + hdr + '" '
        'style="swimlane;startSize=40;fontStyle=1;align=center;fontSize=12;fillColor=' + fill + ';strokeColor=' + stroke + ';html=1;" '
        'vertex="1" parent="1"><mxGeometry x="' + str(x) + '" y="' + str(y) + '" width="' + str(w) + '" height="' + str(calc_h(props, methods)) + '" as="geometry"/></mxCell>')
    # Props section
    prop_html = ''.join(attr_line(v, n, t) + '&lt;br/&gt;' for v,n,t in props)
    ph = len(props) * 18 + 10
    rows.append('<mxCell id="' + cid + '_p" value="' + prop_html + '" '
        'style="text;html=1;strokeColor=#dddddd;fillColor=' + fill + ';align=left;verticalAlign=top;spacingLeft=4;overflow=hidden;rotatable=0;fontSize=11;top=0;left=0;right=0;bottom=1;" '
        'vertex="1" parent="' + cid + '" connectable="0"><mxGeometry x="0" y="40" width="' + str(w) + '" height="' + str(ph) + '" as="geometry"/></mxCell>')
    # Methods section
    meth_html = ''.join(meth_line(v, n, p, r) + '&lt;br/&gt;' for v,n,p,r in methods)
    mh = len(methods) * 18 + 10
    rows.append('<mxCell id="' + cid + '_m" value="' + meth_html + '" '
        'style="text;html=1;strokeColor=none;fillColor=' + fill + ';align=left;verticalAlign=top;spacingLeft=4;overflow=hidden;rotatable=0;fontSize=11;" '
        'vertex="1" parent="' + cid + '" connectable="0"><mxGeometry x="0" y="' + str(40+ph) + '" width="' + str(w) + '" height="' + str(mh) + '" as="geometry"/></mxCell>')
    return '\n'.join(rows)

def attr_line(vis, name, type_):
    v = '+' if vis=='pub' else ('#' if vis=='prot' else '-')
    t = (' : ' + type_) if type_ else ''
    return v + ' ' + H.escape(name + t)

def meth_line(vis, name, params, ret):
    v = '+' if vis=='pub' else ('#' if vis=='prot' else '-')
    r = (' : ' + ret) if ret else ''
    return v + ' ' + H.escape(name + '(' + params + ')' + r)

def calc_h(props, methods):
    return 40 + len(props)*18 + 10 + len(methods)*18 + 10

def rel(rid, src, tgt, label, sa, ea, dashed=False):
    d = 'dashed=1;' if dashed else ''
    return ('<mxCell id="' + rid + '" value="' + H.escape(label) + '" '
        'style="' + d + 'endArrow=' + ea + ';startArrow=' + sa + ';html=1;exitX=1;exitY=0.5;exitDx=0;exitDy=0;fontSize=10;" '
        'edge="1" parent="1" source="' + src + '" target="' + tgt + '">'
        '<mxGeometry relative="1" as="geometry"/></mxCell>')

def dep(rid, src, tgt, label=''):
    return ('<mxCell id="' + rid + '" value="' + H.escape(label) + '" '
        'style="dashed=1;endArrow=open;endFill=0;html=1;fontSize=10;" '
        'edge="1" parent="1" source="' + src + '" target="' + tgt + '">'
        '<mxGeometry relative="1" as="geometry"/></mxCell>')

def inh(rid, src, tgt):
    return ('<mxCell id="' + rid + '" value="" '
        'style="endArrow=block;endFill=0;html=1;exitX=0.5;exitY=1;exitDx=0;exitDy=0;entryX=0.5;entryY=0;entryDx=0;entryDy=0;" '
        'edge="1" parent="1" source="' + src + '" target="' + tgt + '">'
        '<mxGeometry relative="1" as="geometry"/></mxCell>')

def assoc(rid, src, tgt, label='', dashed=False):
    d = 'dashed=1;' if dashed else ''
    return ('<mxCell id="' + rid + '" value="' + H.escape(label) + '" '
        'style="' + d + 'endArrow=open;endFill=0;html=1;fontSize=10;" '
        'edge="1" parent="1" source="' + src + '" target="' + tgt + '">'
        '<mxGeometry relative="1" as="geometry"/></mxCell>')

def lbl(lid, text, x, y, w, fill='#fff2cc', stroke='#d6b656'):
    return ('<mxCell id="' + lid + '" value="' + H.escape(text) + '" '
        'style="text;html=1;strokeColor=' + stroke + ';fillColor=' + fill + ';align=center;verticalAlign=middle;'
        'whiteSpace=wrap;rounded=1;fontStyle=1;fontSize=11;" '
        'vertex="1" parent="1"><mxGeometry x="' + str(x) + '" y="' + str(y) + '" width="' + str(w) + '" height="26" as="geometry"/></mxCell>')

BLU = ('#dae8fc','#6c8ebf')
GRN = ('#d5e8d4','#82b366')
ORG = ('#ffe6cc','#d79b00')
GRY = ('#f5f5f5','#666666')
PUR = ('#e1d5e7','#9673a6')

C = []

# Title
C.append('<mxCell id="title" value="&lt;b style=&quot;font-size:18px;&quot;&gt;Class Diagram &amp;#8211; GLOW-Safari&lt;/b&gt;&lt;br/&gt;'
    '&lt;i style=&quot;font-size:12px;color:#555;&quot;&gt;A Web-Based Glamping and Wildlife Safari Trip Management System | MIT 32046&lt;/i&gt;" '
    'style="text;html=1;strokeColor=none;fillColor=none;align=center;verticalAlign=middle;whiteSpace=wrap;" '
    'vertex="1" parent="1"><mxGeometry x="650" y="12" width="1700" height="55" as="geometry"/></mxCell>')

# ====================== CORE LAYER ======================
C.append(lbl('g_core','Core Framework Layer', 50, 72, 920, '#fff2cc', '#d6b656'))

# Database (singleton)
C.append(cls('Database','Database','final class',
    [('pri','$instance : ?Database',''),('pri','$pdo : PDO','')],
    [('pub','instance()','','self'),('pub','pdo()','','PDO'),
     ('pub','query()','sql, params','PDOStatement'),('pub','fetch()','sql, params','?array'),
     ('pub','fetchAll()','sql, params','array'),('pub','execute()','sql, params','int'),
     ('pub','lastInsertId()','','string'),('pub','beginTransaction()','','void'),
     ('pub','commit()','','void'),('pub','rollBack()','','void'),
     ('pub','inTransaction()','','bool')],
    60, 95, 260, *GRY))

# Model (abstract)
C.append(cls('Model','Model','abstract class',
    [('prot','$table : string',''),('prot','$primaryKey : string',''),('prot','$fillable : array','')],
    [('pub','table()','','string'),('pub','db()','','Database'),
     ('pub','find()','id','?array'),('pub','all()','orderBy','array'),
     ('pub','where()','col, val','array'),('pub','firstWhere()','col, val','?array'),
     ('pub','count()','col, val','int'),('pub','create()','data','int'),
     ('pub','update()','id, data','bool'),('pub','delete()','id','bool')],
    360, 95, 240, *GRY))

# Controller (abstract)
C.append(cls('Controller','Controller','abstract class',
    [],
    [('prot','view()','template, data','void'),('prot','redirect()','path','never'),
     ('prot','back()','fallback','never'),('prot','requireCsrf()','','void')],
    640, 95, 220, *GRY))

# Router
C.append(cls('Router','Router','final class',
    [('pri','$routes : array','')],
    [('pub','get()','pattern, handler, mw','void'),
     ('pub','post()','pattern, handler, mw','void'),
     ('pub','dispatch()','method, uri','void')],
    900, 95, 210, *GRY))

# AuthMiddleware
C.append(cls('AuthMiddleware','AuthMiddleware','final class',
    [],
    [('pub','requireLogin()','','void'),('pub','requireGuest()','','void')],
    50, 400, 220, *GRY))

# RoleMiddleware
C.append(cls('RoleMiddleware','RoleMiddleware','final class',
    [],
    [('pub','requireRole()','roles','void'),('pub','requireAdmin()','','void')],
    300, 400, 220, *GRY))

# ====================== MODEL LAYER ======================
C.append(lbl('g_models','Model Layer (Active Record)', 1120, 72, 1670, '#dae8fc', '#6c8ebf'))

# User
C.append(cls('User','User','',
    [('prot','$table = users',''),('prot','$fillable : array','')],
    [('pub','findByEmail()','email','?array'),('pub','withRole()','id','?array'),
     ('pub','allWithRoles()','orderBy, search, roleId','array'),('pub','countByRole()','','array')],
    1130, 95, 220, *BLU))

# Role
C.append(cls('Role','Role','',
    [('prot','$table = roles','')],
    [],
    1380, 95, 200, *BLU))

# Customer
C.append(cls('Customer','Customer','',
    [('prot','$table = customers','')],
    [('pub','findByUserId()','userId','?array')],
    1600, 95, 200, *BLU))

# Booking
C.append(cls('Booking','Booking','',
    [('prot','$table = bookings',''),('prot','$fillable : array','')],
    [('pub','cleanupExpired()','','int'),('pub','withDetails()','id','?array'),
     ('pub','forUser()','userId, limit, offset','array'),('pub','allWithDetails()','status, filter','array'),
     ('pub','recent()','limit','array'),('pub','arrivalsToday()','','array'),
     ('pub','departuresToday()','','array'),('pub','inHouse()','','array'),
     ('pub','search()','query, limit','array'),('pub','upcomingArrivals()','days','array')],
    1820, 95, 240, *BLU))

# Tent
C.append(cls('Tent','Tent','',
    [('prot','$table = tents','')],
    [('pub','withType()','id','?array'),('pub','allWithTypeAndActiveBooking()','','array'),
     ('pub','statusCounts()','','array')],
    2090, 95, 220, *BLU))

# TentType
C.append(cls('TentType','TentType','',
    [('prot','$table = tent_types','')],
    [],
    2340, 95, 200, *BLU))

# TentTypeImage
C.append(cls('TentTypeImage','TentTypeImage','',
    [('prot','$table = tent_type_images','')],
    [('pub','forType()','tentTypeId','array'),('pub','firstUrl()','tentTypeId','?string')],
    2570, 95, 210, *BLU))

# Guest
C.append(cls('Guest','Guest','',
    [('prot','$table = guests','')],
    [],
    1130, 370, 200, *BLU))

# BookingGuest
C.append(cls('BookingGuest','BookingGuest','',
    [('prot','$table = booking_guests','')],
    [('pub','allForBooking()','bookingId','array')],
    1360, 370, 210, *BLU))

# Safari
C.append(cls('Safari','Safari','',
    [('prot','$table = safaris','')],
    [('pub','allForBooking()','bookingId','array'),('pub','pendingByDate()','','array'),
     ('pub','unassigned()','limit','array'),('pub','scheduleForDate()','date','array')],
    1600, 370, 220, *BLU))

# SafariPackage
C.append(cls('SafariPackage','SafariPackage','',
    [('prot','$table = safari_packages','')],
    [('pub','allWithSlot()','orderBy, q','array')],
    1850, 370, 210, *BLU))

# SafariPackageImage
C.append(cls('SafariPackageImage','SafariPackageImage','',
    [('prot','$table = safari_package_images','')],
    [('pub','forPackage()','packageId','array'),('pub','firstUrl()','packageId','?string')],
    2090, 370, 210, *BLU))

# SafariAssignment
C.append(cls('SafariAssignment','SafariAssignment','',
    [('prot','$table = safari_assignments','')],
    [('pub','forSafari()','safariId','?array')],
    2340, 370, 210, *BLU))

# Vehicle
C.append(cls('Vehicle','Vehicle','',
    [('prot','$table = vehicles','')],
    [],
    2570, 370, 200, *BLU))

# MealPlan
C.append(cls('MealPlan','MealPlan','',
    [('prot','$table = meal_plans','')],
    [('pub','allWithMealTime()','orderBy, q','array')],
    1130, 650, 200, *BLU))

# MealPlanImage
C.append(cls('MealPlanImage','MealPlanImage','',
    [('prot','$table = meal_plan_images','')],
    [('pub','forPlan()','planId','array'),('pub','firstUrl()','planId','?string')],
    1360, 650, 210, *BLU))

# BookingMeal
C.append(cls('BookingMeal','BookingMeal','',
    [('prot','$table = booking_meals','')],
    [('pub','allForBooking()','bookingId','array'),('pub','serviceSchedule()','','array')],
    1600, 650, 210, *BLU))

# Payment
C.append(cls('Payment','Payment','',
    [('prot','$table = payments','')],
    [('pub','allForBooking()','bookingId','array'),('pub','pendingWithEvidence()','','array'),
     ('pub','pendingCount()','','int'),('pub','revenueThisMonth()','','float'),
     ('pub','verifiedRevenue()','from, to','float'),('pub','allWithFilters()','filters','array')],
    1840, 650, 230, *BLU))

# PaymentEvidence
C.append(cls('PaymentEvidence','PaymentEvidence','',
    [('prot','$table = payment_evidence','')],
    [],
    2100, 650, 210, *BLU))

# Invoice
C.append(cls('Invoice','Invoice','',
    [('prot','$table = invoices','')],
    [('pub','forBooking()','bookingId','?array'),
     ('pub','nextNumberForDate()','date','string')],
    2340, 650, 220, *BLU))

# Notification
C.append(cls('Notification','Notification','',
    [('prot','$table = notifications','')],
    [('pub','unreadCount()','userId','int'),('pub','latestForUser()','userId','array'),
     ('pub','markAsRead()','id, userId','void'),('pub','markAllAsRead()','userId','void')],
    1130, 920, 210, *BLU))

# Promotion
C.append(cls('Promotion','Promotion','',
    [('prot','$table = promotions','')],
    [('pub','findByCode()','code','?array'),('pub','validByCode()','code, nights, date','?array')],
    1380, 920, 210, *BLU))

# SeasonalPricing
C.append(cls('SeasonalPricing','SeasonalPricing','',
    [('prot','$table = seasonal_pricing','')],
    [('pub','forDate()','date','?array')],
    1620, 920, 200, *BLU))

# EmailLog
C.append(cls('EmailLog','EmailLog','',
    [('prot','$table = email_logs','')],
    [('pub','hasSent()','bookingId, type','bool'),('pub','record()','bookingId, email, type, subject','int')],
    1850, 920, 220, *BLU))

# SystemSetting
C.append(cls('SystemSetting','SystemSetting','',
    [('prot','$table = system_settings','')],
    [('pub','get()','key, default','mixed'),('pub','set()','key, value','void')],
    2100, 920, 200, *BLU))

# ====================== SERVICE LAYER ======================
C.append(lbl('g_svcs','Service Layer', 50, 660, 1040, '#d5e8d4', '#82b366'))

# PricingEngine
C.append(cls('PricingEngine','PricingEngine','',
    [],
    [('pub','seasonalMultiplier()','date','float'),('pub','nightlyRates()','typeId, in, out','array'),
     ('pub','calculateAccommodation()','typeId, in, out, guests','float'),
     ('pub','calculateSafari()','pkgId, date, guests','float'),
     ('pub','calculateMeals()','planId, date, guests, nights','float'),
     ('pub','getPriceBreakdown()','bookingId','array'),
     ('pub','applyPromotion()','bookingId, code','bool'),
     ('pub','calculateTotal()','bookingId','array')],
    60, 685, 240, *GRN))

# AvailabilityEngine
C.append(cls('AvailabilityEngine','AvailabilityEngine','',
    [],
    [('pub','getAvailableTents()','in, out, excl','array'),
     ('pub','getAvailableTentTypes()','in, out, guests','array'),
     ('pub','getAvailableTentsOfType()','typeId, in, out','array'),
     ('pub','isTentAvailable()','tentId, in, out','bool')],
    330, 685, 240, *GRN))

# BookingService
C.append(cls('BookingService','BookingService','',
    [('pri','$pricing : PricingEngine',''),('pri','$availability : AvailabilityEngine','')],
    [('pub','pricing()','','PricingEngine'),
     ('pub','createPreBooking()','userId, tentId, in, out, guests','int'),
     ('pub','updatePreBooking()','bookingId, tentId, in, out, guests','void'),
     ('pub','addSafari()','bookingId, pkgId, date, guests','void'),
     ('pub','addMeal()','bookingId, planId, date, guests','void'),
     ('pub','addGuest()','bookingId, data','int'),
     ('pub','confirmBooking()','bookingId, promoCode','void'),
     ('pub','uploadPaymentSlip()','bookingId, file','array'),
     ('pub','walkInBooking()','data','array'),
     ('pub','cancelBooking()','bookingId, reason, isCustomer','void')],
    600, 685, 250, *GRN))

# ResourceAllocationService
C.append(cls('ResourceAllocationService','ResourceAllocationService','',
    [],
    [('pub','assignResources()','bookingId','array'),('pub','autoAssignSafari()','safariId','array'),
     ('pub','assignToSafari()','safariId, vehicleId','array'),
     ('pub','findAvailableVehicle()','safariId','?array'),
     ('pub','isVehicleFree()','vehicleId, date, start, end','bool'),
     ('pub','getBusyVehicleIds()','date, start, end','array')],
    60, 1000, 250, *GRN))

# NotificationService
C.append(cls('NotificationService','NotificationService','',
    [],
    [('pub','notifyUser()','userId, type, msg, bkId','void'),
     ('pub','notifyRole()','roleName, type, msg, bkId','void'),
     ('pub','unreadCountForCurrentUser()','','int'),
     ('pub','latestForCurrentUser()','limit','array'),
     ('pub','markAsRead()','notifId','void')],
    340, 1000, 240, *GRN))

# EmailService
C.append(cls('EmailService','EmailService','',
    [],
    [('pub','sendBookingSubmitted()','bookingId','bool'),
     ('pub','sendAdminNewBooking()','bookingId','bool'),
     ('pub','sendBookingConfirmed()','bookingId, force','bool'),
     ('pub','sendPaymentRejected()','bookingId, reason','bool'),
     ('pub','sendBookingCancelled()','bookingId, reason','bool'),
     ('pub','sendCheckinReminder()','bookingId, force','bool')],
    610, 1000, 240, *GRN))

# CancellationPolicyService
C.append(cls('CancellationPolicyService','CancellationPolicyService','',
    [],
    [('pub','canCustomerCancel()','booking','array'),
     ('pub','hoursUntilCheckin()','checkInDate','float')],
    60, 1290, 250, *GRN))

# ====================== CONTROLLER LAYER ======================
C.append(lbl('g_ctrl','Controller Layer', 2780, 72, 530, '#e1d5e7', '#9673a6'))

ctrl_x = 2790
ctrl_classes = [
    ('AuthCtrl','AuthController','',
     [('pub','showLogin()','','void'),('pub','login()','','void'),
      ('pub','register()','','void'),('pub','logout()','','void')],
     ctrl_x, 95),
    ('HomeCtrl','HomeController','',
     [('pub','index()','','void'),('pub','search()','','void')],
     ctrl_x, 310),
    ('NotifCtrl','NotificationController','',
     [('pub','index()','','void'),('pub','markAsRead()','id','void'),
      ('pub','markAllAsRead()','','void'),('pub','unreadCount()','','void')],
     ctrl_x, 450),
    ('BkCtrl','BookingController','Customer',
     [('pub','dashboard()','','void'),('pub','step1()','','void'),('pub','postStep1()','','void'),
      ('pub','step5()','','void'),('pub','postStep5()','','void'),
      ('pub','cancel()','id','void'),('pub','invoice()','id','void')],
     ctrl_x, 620),
    ('FoCtrl','FrontOfficeController','Staff',
     [('pub','dashboard()','','void'),('pub','checkIn()','id','void'),
      ('pub','checkOut()','id','void'),('pub','walkInCreate()','','void'),
      ('pub','arrivals()','','void'),('pub','tentStatus()','','void')],
     ctrl_x, 840),
    ('FinCtrl','FinanceController','Staff',
     [('pub','dashboard()','','void'),('pub','verify()','id','void'),
      ('pub','reject()','id','void'),('pub','refund()','','void'),('pub','reports()','','void')],
     ctrl_x, 1040),
    ('OpsCtrl','OpsCoordController','Staff',
     [('pub','dashboard()','','void'),('pub','assignSafari()','','void'),
      ('pub','vehicles()','','void'),('pub','meals()','','void'),('pub','dailyReport()','','void')],
     ctrl_x, 1210),
    ('AdmCtrl','AdminController','Admin',
     [('pub','dashboard()','','void'),('pub','bookings()','','void'),
      ('pub','settings()','','void'),('pub','saveSettings()','','void')],
     ctrl_x, 1390),
]

for cid, cname, ns, methods, cx, cy in ctrl_classes:
    C.append(cls(cid, cname, ns if ns else '',
        [],
        methods, cx, cy, 250, *PUR))

# Admin sub-controllers (compact)
admin_subs = [
    ('UserCtrl','UserController','Admin',
     [('pub','index()','','void'),('pub','store()','','void'),('pub','destroy()','id','void')],
     3070, 95),
    ('TentTypeCtrl','TentTypeController','Admin',
     [('pub','index()','','void'),('pub','store()','','void'),('pub','destroy()','id','void')],
     3070, 270),
    ('TentCtrl','TentController','Admin',
     [('pub','index()','','void'),('pub','store()','','void'),('pub','destroy()','id','void')],
     3070, 430),
    ('SafPkgCtrl','SafariPackageController','Admin',
     [('pub','index()','','void'),('pub','store()','','void'),('pub','destroy()','id','void')],
     3070, 590),
    ('MealCtrl','MealPlanController','Admin',
     [('pub','index()','','void'),('pub','store()','','void'),('pub','destroy()','id','void')],
     3070, 750),
    ('PromoCtrl','PromotionController','Admin',
     [('pub','index()','','void'),('pub','store()','','void'),('pub','destroy()','id','void')],
     3070, 910),
    ('SeasonCtrl','SeasonalPricingController','Admin',
     [('pub','index()','','void'),('pub','store()','','void'),('pub','destroy()','id','void')],
     3070, 1070),
]
for cid, cname, ns, methods, cx, cy in admin_subs:
    C.append(cls(cid, cname, ns,
        [],
        methods, cx, cy, 230, *PUR))

# ====================== INHERITANCE ========================
# Models extend Model
for m in ['User','Role','Customer','Guest','Booking','BookingGuest','BookingMeal',
          'Tent','TentType','TentTypeImage','Safari','SafariPackage','SafariPackageImage',
          'SafariAssignment','Vehicle','MealPlan','MealPlanImage','Payment','PaymentEvidence',
          'Invoice','Notification','Promotion','SeasonalPricing','EmailLog','SystemSetting']:
    C.append(inh('inh_'+m, m, 'Model'))

# Controllers extend Controller
for ct in ['AuthCtrl','HomeCtrl','NotifCtrl','BkCtrl','FoCtrl','FinCtrl','OpsCtrl',
           'AdmCtrl','UserCtrl','TentTypeCtrl','TentCtrl','SafPkgCtrl','MealCtrl','PromoCtrl','SeasonCtrl']:
    C.append(inh('inh_'+ct, ct, 'Controller'))

# ====================== KEY DEPENDENCIES ===================
# BookingService depends on PricingEngine + AvailabilityEngine
C.append(dep('d_bs_pe', 'BookingService', 'PricingEngine', 'uses'))
C.append(dep('d_bs_ae', 'BookingService', 'AvailabilityEngine', 'uses'))
# BookingController uses BookingService + PricingEngine
C.append(dep('d_bkc_bs', 'BkCtrl', 'BookingService', 'uses'))
C.append(dep('d_bkc_pe', 'BkCtrl', 'PricingEngine', 'uses'))
# Key service dependencies on Models
C.append(dep('d_pe_sp', 'PricingEngine', 'SeasonalPricing', 'queries'))
C.append(dep('d_pe_tt', 'PricingEngine', 'TentType', 'queries'))
C.append(dep('d_ae_tent', 'AvailabilityEngine', 'Tent', 'queries'))
C.append(dep('d_bs_bk', 'BookingService', 'Booking', 'manages'))
C.append(dep('d_ra_sa', 'ResourceAllocationService', 'SafariAssignment', 'manages'))
C.append(dep('d_ra_v', 'ResourceAllocationService', 'Vehicle', 'queries'))
C.append(dep('d_es_el', 'EmailService', 'EmailLog', 'records'))
C.append(dep('d_ns_n', 'NotificationService', 'Notification', 'manages'))
# Database used by Model
C.append(dep('d_model_db', 'Model', 'Database', 'uses'))

# Middleware dependencies
C.append(dep('d_rm_am', 'RoleMiddleware', 'AuthMiddleware', 'delegates'))

# ====================== LEGEND ============================
C.append('<mxCell id="leg" value="" style="rounded=0;whiteSpace=wrap;html=1;fillColor=#f9f9f9;strokeColor=#333333;strokeWidth=1;" vertex="1" parent="1"><mxGeometry x="60" y="1430" width="850" height="160" as="geometry"/></mxCell>')
C.append('<mxCell id="lt0" value="&lt;b&gt;Legend&lt;/b&gt;" style="text;html=1;strokeColor=none;fillColor=none;align=center;fontSize=12;fontStyle=1;" vertex="1" parent="1"><mxGeometry x="60" y="1432" width="850" height="22" as="geometry"/></mxCell>')
items = [
    ('lt1','Blue = Core Business Model class',62,1456),
    ('lt2','Green = Service Layer class',62,1476),
    ('lt3','Purple = Controller class',62,1496),
    ('lt4','Grey = Framework / Middleware class',62,1516),
    ('lt5','+ public  #  protected  - private  (visibility prefix)',450,1456),
    ('lt6','Open triangle arrow = Inheritance (extends)',450,1476),
    ('lt7','Dashed open arrow = Dependency / Uses',450,1496),
    ('lt8','<<abstract>>, <<final>>, stereotype shown in header',450,1516),
    ('lt9','Methods shown as: visibility name(params) : returnType',62,1536),
    ('lt10','Note: Only key public methods shown for clarity',450,1536),
]
for tid, text, tx, ty in items:
    C.append('<mxCell id="' + tid + '" value="' + H.escape(text) + '" style="text;html=1;strokeColor=none;fillColor=none;align=left;fontSize=10;" vertex="1" parent="1"><mxGeometry x="' + str(tx) + '" y="' + str(ty) + '" width="380" height="18" as="geometry"/></mxCell>')

header = ('<?xml version="1.0" encoding="UTF-8"?>\n'
    '<mxfile host="app.diagrams.net" modified="2026-08-30T12:30:00.000Z" agent="Mozilla/5.0" version="21.0.0" type="device">\n'
    '  <diagram id="cd_glowsafari" name="Class Diagram - GLOW-Safari">\n'
    '    <mxGraphModel dx="2500" dy="1800" grid="1" gridSize="10" guides="1" '
    'tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" '
    'pageWidth="3500" pageHeight="1800" background="#ffffff" math="0" shadow="0">\n'
    '      <root>\n        <mxCell id="0" />\n        <mxCell id="1" parent="0" />\n')
footer = '\n      </root>\n    </mxGraphModel>\n  </diagram>\n</mxfile>'

with open('docs/diagrams/class_diagram_glowsafari.drawio', 'w', encoding='utf-8') as f:
    f.write(header + '\n'.join(C) + footer)
print('CD_SUCCESS')
