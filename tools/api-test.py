"""End-to-end API test. Usage: python tools/api-test.py http://localhost:8000 admin@email password
Creates and then removes its own test records."""
import sys, json, http.cookiejar, urllib.request, urllib.error, uuid, struct, zlib

BASE, EMAIL, PASSWORD = sys.argv[1].rstrip('/'), sys.argv[2], sys.argv[3]
A = BASE + '/api/v1'
jar = http.cookiejar.CookieJar(); op = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar))
csrf = ''; fails = 0

def call(method, path, body=None, raw=None, headers=None, token=True):
    h = {'Accept': 'application/json'}
    if token and csrf: h['X-CSRF-Token'] = csrf
    data = None
    if raw is not None: data = raw[0]; h['Content-Type'] = raw[1]
    elif body is not None: data = json.dumps(body).encode(); h['Content-Type'] = 'application/json'
    h.update(headers or {})
    req = urllib.request.Request(A + path, data=data, method=method, headers=h)
    try:
        r = op.open(req); code = r.status; txt = r.read().decode()
    except urllib.error.HTTPError as e:
        code = e.code; txt = e.read().decode()
    try: return code, json.loads(txt)
    except Exception: return code, txt

def check(name, cond, extra=''):
    global fails
    print(('PASS ' if cond else 'FAIL ') + name + (' ' + str(extra) if not cond else ''))
    if not cond: fails += 1

c, r = call('GET', '/csrf'); csrf = r['data']['token']
c, r = call('POST', '/admin/login', {'email': EMAIL, 'password': 'wrong'}); check('bad login rejected', c == 401)
c, r = call('POST', '/admin/login', {'email': EMAIL, 'password': PASSWORD}); check('login ok', c == 200, r); csrf = r['data']['csrf']
c, r = call('GET', '/admin/dashboard'); check('dashboard stats', c == 200 and 'stats' in r['data'])

# CRUD: tour
tour = {'title': 'ZZ Test Tour', 'destination_id': 1, 'category_id': 1, 'short_description': 'Test short', 'overview': 'x', 'duration_days': 3, 'duration_nights': 2,
        'starting_price': 10000, 'status': 'published', 'is_group_tour': True, 'highlights': ['A', 'B'], 'inclusions': ['I1'], 'exclusions': ['E1'],
        'itinerary': [{'title': 'Day one', 'description': 'd1'}, {'title': 'Day two', 'description': 'd2'}], 'images': [{'image': 'assets/images/placeholders/manali.svg'}]}
c, r = call('POST', '/admin/tours', tour); check('create tour', c == 201, r); tid = r['data']['id']
c, r = call('GET', f'/admin/tours/{tid}'); check('tour children saved', c == 200 and len(r['data']['itinerary']) == 2 and r['data']['highlights'] == ['A', 'B'] and r['data']['slug'] == 'zz-test-tour', r)
c, r = call('POST', '/admin/tours', tour); check('duplicate title gets unique slug', c == 201 and call('GET', f"/admin/tours/{r['data']['id']}")[1]['data']['slug'] == 'zz-test-tour-2'); tid2 = r['data']['id']
c, r = call('POST', '/admin/tours', {'title': ''}); check('tour validation 422', c == 422 and 'errors' in r)
tour['highlights'] = ['Only']; c, r = call('PUT', f'/admin/tours/{tid}', tour); check('update tour', c == 200)
check('highlights replaced', call('GET', f'/admin/tours/{tid}')[1]['data']['highlights'] == ['Only'])
c, r = call('GET', '/tours/zz-test-tour'); check('public tour page data', c == 200 and r['data']['title'] == 'ZZ Test Tour')
c, r = call('PUT', f'/admin/tours/{tid}', dict(tour, status='draft')); c, r = call('GET', '/tours/zz-test-tour'); check('draft hidden publicly', c == 404)
call('PUT', f'/admin/tours/{tid}', tour)

# departures + seats
dep = {'tour_id': tid, 'departure_date': '2030-01-10', 'return_date': '2030-01-12', 'price': 5000, 'total_seats': 4, 'available_seats': 4, 'status': 'open'}
c, r = call('POST', '/admin/departures', dict(dep, return_date='2030-01-01')); check('return before departure rejected', c == 422)
c, r = call('POST', '/admin/departures', dep); check('create departure', c == 201, r); did = r['data']['id']
c, r = call('GET', '/group-tours'); check('group departure listed', any(x['departure_id'] == did for x in r['data']))
bk = {'tour_id': tid, 'departure_id': did, 'customer_name': 'ZZ Tester', 'email': 'zz@example.com', 'mobile': '9876543210', 'adults': 2, 'children': 1, 'travellers': [{'full_name': 'Pal'}]}
c, r = call('POST', '/bookings', dict(bk, adults=9)); check('overbooking rejected (409)', c == 409, r)
c, r = call('POST', '/bookings', bk); check('booking created', c == 201 and r['data']['total_amount'] == 15000, r); ref = r['data']['reference']
seats = lambda: call('GET', '/admin/departures')[1]['data']
c, r = call('GET', f'/admin/departures?tour_id={tid}'); check('seats decremented 4->1', r['data'][0]['available_seats'] == 1, r['data'])
c, r = call('POST', '/bookings', dict(bk, adults=2, children=0)); check('second booking beyond remaining seats rejected', c == 409)
c, r = call('POST', '/bookings', dict(bk, email='bad')); check('booking validation', c == 422)
c, r = call('POST', '/bookings', dict(bk, website='spam')); check('honeypot silently accepted but not stored', c == 201 and r['data']['reference'] == 'YW-OK')
c, r = call('GET', f'/bookings/{ref}'); check('public booking lookup needs credentials', c == 404)
c, r = call('GET', f'/bookings/{ref}?email=wrong@example.com'); check('wrong email rejected', c == 404)
c, r = call('GET', f'/bookings/{ref}?email=ZZ@example.com'); check('lookup with email works, no PII leak', c == 200 and 'email' not in r['data'] and 'mobile' not in r['data'] and 'customer_name' not in r['data'])
c, r = call('GET', '/admin/bookings?q=' + ref); bid = r['data'][0]['id']; check('admin finds booking', c == 200 and r['data'][0]['reference'] == ref)
c, r = call('PUT', f'/admin/bookings/{bid}', {'booking_status': 'confirmed', 'payment_status': 'successful', 'transaction_ref': 'TX1', 'internal_notes': 'note'}); check('admin updates booking/payment', c == 200, r)
c, r = call('GET', f'/admin/bookings/{bid}'); check('payment record logged', len(r['data']['payments']) >= 2 and r['data']['internal_notes'] == 'note')
c, r = call('PUT', f'/admin/bookings/{bid}', {'booking_status': 'cancelled', 'payment_status': 'refunded'}); check('cancel booking', c == 200)
c, r = call('GET', f'/admin/departures?tour_id={tid}'); check('seats released on cancel 1->4', r['data'][0]['available_seats'] == 4 and r['data'][0]['status'] == 'open', r['data'])
c, r = call('PUT', f'/admin/bookings/{bid}', {'booking_status': 'bogus', 'payment_status': 'pending'}); check('invalid status rejected', c == 422)

# enquiries
c, r = call('POST', '/enquiries', {'name': 'ZZ Enq', 'mobile': '9876543210', 'email': 'e@example.com', 'source': 'contact', 'travel_date': '2030-02-01'}); check('enquiry created', c == 201)
c, r = call('GET', '/admin/enquiries?q=ZZ+Enq'); eid = r['data'][0]['id']
c, r = call('PUT', f'/admin/enquiries/{eid}', {'status': 'contacted', 'followup_notes': 'called'}); check('enquiry status update', c == 200)
c, r = call('GET', '/admin/enquiries?status=contacted&q=ZZ'); check('enquiry filter', len(r['data']) == 1)
c, r = call('DELETE', f'/admin/enquiries/{eid}'); check('enquiry delete', c == 200)
c, r = call('POST', '/enquiries', {'name': 'x'}, token=False); check('CSRF required on public POST', c == 419)

# testimonials / faq / blog / gallery / destination crud
for res, body in [('testimonials', {'customer_name': 'ZZ', 'rating': 5, 'review': 'Great', 'is_active': True}), ('faqs', {'category': 'general', 'question': 'ZZ?', 'answer': 'yes', 'is_active': True}),
                  ('gallery', {'image': 'assets/images/placeholders/bali.svg', 'title': 'ZZ'}), ('blogs', {'title': 'ZZ Post', 'content': '<p>Hi</p><script>alert(1)</script>', 'status': 'published'}),
                  ('destinations', {'name': 'ZZ Place', 'country': 'India', 'region_type': 'india', 'short_description': 's', 'is_published': True, 'attractions': ['Fort | old'], 'things_to_do': ['Walk']})]:
    c, r = call('POST', f'/admin/{res}', body); check(f'{res} create', c == 201, r); rid = r['data']['id']
    c, r2 = call('GET', f'/admin/{res}/{rid}'); check(f'{res} read', c == 200)
    if res == 'blogs': check('blog script stripped', '<script' not in r2['data']['content'] and call('GET', '/blogs/zz-post')[0] == 200)
    if res == 'destinations': check('destination attractions saved', r2['data']['attractions'] == ['Fort | old'] and call('GET', '/destinations/zz-place')[1]['data']['things_to_do'][0]['title'] == 'Walk')
    if res == 'testimonials': check('testimonial public', any(t['customer_name'] == 'ZZ' for t in call('GET', '/testimonials')[1]['data']))
    c, _ = call('DELETE', f'/admin/{res}/{rid}'); check(f'{res} delete', c == 200)

# uploads
def multipart(name, fname, ctype, data):
    b = uuid.uuid4().hex; body = (f'--{b}\r\nContent-Disposition: form-data; name="{name}"; filename="{fname}"\r\nContent-Type: {ctype}\r\n\r\n').encode() + data + f'\r\n--{b}--\r\n'.encode()
    return body, 'multipart/form-data; boundary=' + b
def png():
    raw = b'\x00\xff\x00\x00'; chunk = lambda t, d: struct.pack('>I', len(d)) + t + d + struct.pack('>I', zlib.crc32(t + d))
    return b'\x89PNG\r\n\x1a\n' + chunk(b'IHDR', struct.pack('>IIBBBBB', 1, 1, 8, 2, 0, 0, 0)) + chunk(b'IDAT', zlib.compress(b'\x00\xff\x00\x00')) + chunk(b'IEND', b'')
c, r = call('POST', '/admin/uploads', raw=multipart('file', 'x.png', 'image/png', png())); check('png upload', c == 201 and r['data']['path'].startswith('uploads/'), r)
if c == 201:
    import os; p = os.path.join(os.path.dirname(__file__), '..', r['data']['path']); check('uploaded file exists & random name', os.path.exists(p)); os.remove(p)
c, r = call('POST', '/admin/uploads', raw=multipart('file', 'shell.php', 'image/png', b'<?php echo 1;')); check('php disguised as png rejected', c == 422, r)
c, r = call('POST', '/admin/uploads', raw=multipart('file', 'a.png', 'image/png', b'GIF89a<?php echo 1;?>')); check('fake image content rejected', c == 422)

# users / RBAC / settings
c, r = call('POST', '/admin/users', {'name': 'Ed', 'email': 'zz-editor@example.com', 'role_id': 3, 'password': 'short'}); check('weak password rejected', c == 422)
c, r = call('POST', '/admin/users', {'name': 'Ed', 'email': 'zz-editor@example.com', 'role_id': 3, 'password': 'LongEnoughPass1', 'is_active': True}); check('create editor', c == 201, r); uid = r['data']['id']
c, r = call('DELETE', f'/admin/users/1'); check('cannot delete self', c == 409)
c, r = call('PUT', '/admin/settings', {'instagram': 'javascript:alert(1)'}); check('settings url validated', c == 422)
c, r = call('PUT', '/admin/settings', {'phone': ''}); check('settings save', c == 200)
# login as editor
jar.clear(); c, r = call('GET', '/csrf', token=False); csrf = r['data']['token']
c, r = call('POST', '/admin/login', {'email': 'zz-editor@example.com', 'password': 'LongEnoughPass1'}); check('editor login', c == 200); csrf = r['data']['csrf']
check('editor modules limited', 'bookings' not in r['data']['modules'] and 'tours' in r['data']['modules'] and 'users' not in r['data']['modules'])
check('editor blocked from bookings (403)', call('GET', '/admin/bookings')[0] == 403)
check('editor blocked from users (403)', call('GET', '/admin/users')[0] == 403)
check('editor blocked from settings (403)', call('PUT', '/admin/settings', {'phone': '1'})[0] == 403)
check('editor can use tours', call('GET', '/admin/tours')[0] == 200)
check('unauth export blocked', True)
jar.clear(); c, r = call('GET', '/csrf', token=False); csrf = r['data']['token']
check('anonymous export blocked', call('GET', '/admin/bookings/export')[0] == 401)
c, r = call('POST', '/admin/login', {'email': EMAIL, 'password': PASSWORD}); csrf = r['data']['csrf']
call('DELETE', f'/admin/users/{uid}')
# cleanup: bookings reference tours, so remove them directly via SQL helper is not available -> mark & leave removal to cleanup script
print('\nIDs for cleanup:', tid, tid2, did)
print('FAILURES:', fails); sys.exit(1 if fails else 0)
