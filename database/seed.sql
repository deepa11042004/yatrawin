-- Yatrawin seed data. SAMPLE CONTENT: replace tours, prices, dates and policies with verified details.
-- No customers, testimonials, prices or departures are seeded. The admin account is created by database/install.php.
SET NAMES utf8mb4;

INSERT INTO admin_roles (id, name, slug, description) VALUES
 (1,'Super Admin','super_admin','Full access including users and settings'),
 (2,'Manager','manager','Tours, destinations, bookings, enquiries and content'),
 (3,'Editor','editor','Content only: destinations, tours, blogs, gallery, FAQs, testimonials');

INSERT INTO website_settings (setting_key, setting_value) VALUES
 ('site_name','Yatrawin'),
 ('tagline','Comfort | Luxury | Peace'),
 ('logo','assets/logo/logo-trimmed.png'),
 ('favicon','assets/logo/favicon.png'),
 ('contact_email','customercare@yatrawin.com'),
 ('phone','+91 89294 10374'),
 ('whatsapp',''),
 ('address',''),
 ('instagram','https://www.instagram.com/yatrawin/'),
 ('facebook',''),
 ('youtube',''),
 ('footer_description','Discover incredible destinations, explore exciting group tours, and create unforgettable holiday memories with Yatrawin.'),
 ('copyright','© 2026 Yatrawin, a unit of Vedawin Resort & Services Private Limited. All Rights Reserved.'),
 ('seo_title','Yatrawin – Explore Group Tours, Holiday Packages & Travel Experiences'),
 ('seo_description','Explore exciting group tours, customized holiday packages, adventure trips and luxury holidays with Yatrawin. Discover beautiful destinations and make unforgettable memories.');

INSERT INTO tour_categories (id, name, slug, description, sort_order) VALUES
 (1,'Group Tours','group-tours','Travel with fellow explorers, discover exciting destinations, and create unforgettable memories together.',1),
 (2,'Adventure Tours','adventure-tours','Experience thrilling activities, beautiful landscapes, and exciting outdoor adventures.',2),
 (3,'Family Holidays','family-holidays','Enjoy quality time with your loved ones through comfortable and memorable holidays.',3),
 (4,'Couple & Honeymoon','couple-honeymoon','Celebrate special moments with romantic destinations and beautiful holiday experiences.',4),
 (5,'Luxury Holidays','luxury-holidays','Discover premium stays, beautiful destinations, and relaxing travel experiences.',5),
 (6,'Customized Tours','customized-tours','Choose your destination and let us help plan an itinerary based on your preferences.',6);

INSERT INTO destinations (id, name, slug, country, state, region_type, short_description, introduction, about, best_time_to_visit, travel_information, card_image, hero_image, is_featured, sort_order, seo_title, meta_description) VALUES
 (1,'Manali','manali','India','Himachal Pradesh','india','Discover snow-covered mountains, scenic valleys, adventure activities, and peaceful Himalayan surroundings.','Manali is a mountain town in Himachal Pradesh known for its Himalayan scenery, river valleys and outdoor activities.','Surrounded by majestic mountains, lush green valleys and beautiful rivers, Manali suits travellers looking for adventure, relaxation and unforgettable memories.','Generally March to June for pleasant weather and October to February for snow. Check conditions before travelling.','Travel details such as routes, permits and road conditions vary by season. Our team will share current guidance when you enquire.','assets/images/placeholders/manali.svg','assets/images/placeholders/manali-2.svg',1,1,'Manali Tour Packages & Group Trips | Yatrawin','Explore Manali with Yatrawin. Discover snow-covered mountains, scenic valleys and adventure activities on thoughtfully planned group tours.'),
 (2,'Shimla','shimla','India','Himachal Pradesh','india','Experience colonial charm, beautiful mountain views, pleasant weather, and memorable sightseeing.','Shimla is a hill station in Himachal Pradesh with colonial-era architecture, pine forests and Himalayan views.','Enjoy breathtaking Himalayan views, charming streets, peaceful surroundings and refreshing mountain experiences.','Generally March to June for mild weather and December to February for snowfall.','Hill roads can be winding and weather dependent. Our team will share current guidance when you enquire.','assets/images/placeholders/shimla.svg','assets/images/placeholders/shimla-2.svg',1,2,'Shimla Tour Packages & Group Trips | Yatrawin','Experience the charm of the hills with Yatrawin. Explore Shimla on comfortable, well-planned holiday packages.'),
 (3,'Kasol','kasol','India','Himachal Pradesh','india','Explore the beauty of the Parvati Valley, enjoy riverside views, and experience peaceful mountain surroundings.','Kasol sits on the banks of the Parvati River and is a base for scenic walks and valley exploration.','Escape into nature, explore beautiful landscapes, and enjoy the peaceful atmosphere of the Parvati Valley.','Generally March to June and September to November.','Mobile coverage can be limited in the valley. Our team will share current guidance when you enquire.','assets/images/placeholders/kasol.svg','assets/images/placeholders/kasol-2.svg',1,3,'Kasol Tour Packages & Group Trips | Yatrawin','Find your peace in the mountains. Explore Kasol and the Parvati Valley with Yatrawin.'),
 (4,'Kashmir','kashmir','India','Jammu & Kashmir','india','Discover breathtaking valleys, beautiful lakes, snow-covered landscapes, and unforgettable natural beauty.','Kashmir is known for its valleys, lakes and mountain landscapes.','From tranquil lakes to snow-covered peaks, Kashmir offers scenery that stays with you long after the journey ends.','Generally April to October for pleasant weather and December to February for snow.','Please check current travel advisories and document requirements before booking. Our team will share guidance.','assets/images/placeholders/kashmir.svg','assets/images/placeholders/kashmir-2.svg',1,4,'Kashmir Tour Packages | Yatrawin','Discover breathtaking valleys, lakes and snow-covered landscapes with Yatrawin Kashmir holidays.'),
 (5,'Jaipur','jaipur','India','Rajasthan','india','Experience royal heritage, magnificent forts, colourful markets, and the rich culture of Rajasthan.','Jaipur, the capital of Rajasthan, is known for its palaces, forts and bustling bazaars.','Experience royal heritage, magnificent forts, colourful markets and the rich culture of Rajasthan.','Generally October to March, when the weather is cooler.','Summers are very hot, so plan sightseeing for mornings and evenings. Our team will share guidance.','assets/images/placeholders/jaipur.svg','assets/images/placeholders/jaipur-2.svg',0,5,'Jaipur Tour Packages | Yatrawin','Experience royal heritage, magnificent forts and colourful markets with Yatrawin Jaipur holidays.'),
 (6,'Bali','bali','Indonesia',NULL,'international','Discover tropical beaches, beautiful resorts, lush landscapes, and cultural experiences.','Bali is an Indonesian island known for beaches, rice terraces, temples and resorts.','Discover tropical beaches, beautiful resorts, lush landscapes and rich cultural experiences.','Generally April to October (dry season).','Check passport validity, visa and entry requirements for your nationality before travelling.','assets/images/placeholders/bali.svg','assets/images/placeholders/bali-2.svg',1,6,'Bali Tour Packages | Yatrawin','Discover tropical beaches, resorts and cultural experiences with Yatrawin Bali holidays.'),
 (7,'Dubai','dubai','United Arab Emirates',NULL,'international','Explore modern architecture, luxury shopping, desert adventures, and exciting city attractions.','Dubai is a modern city known for its skyline, shopping and desert experiences.','Explore modern architecture, luxury shopping, desert adventures and exciting city attractions.','Generally November to March, when the weather is cooler.','Check passport validity, visa and entry requirements before travelling.','assets/images/placeholders/dubai.svg','assets/images/placeholders/dubai-2.svg',1,7,'Dubai Tour Packages | Yatrawin','Explore modern architecture, shopping and desert adventures with Yatrawin Dubai holidays.'),
 (8,'Maldives','maldives','Maldives',NULL,'international','Experience crystal-clear waters, tropical islands, beautiful resorts, and peaceful beach holidays.','The Maldives is an island nation known for lagoons, coral reefs and resort stays.','Experience crystal-clear waters, tropical islands, beautiful resorts and peaceful beach holidays.','Generally November to April (dry season).','Check passport validity and entry requirements before travelling.','assets/images/placeholders/maldives.svg','assets/images/placeholders/maldives-2.svg',0,8,'Maldives Tour Packages | Yatrawin','Experience crystal-clear waters and peaceful beach holidays with Yatrawin Maldives packages.'),
 (9,'Thailand','thailand','Thailand',NULL,'international','Discover beautiful beaches, vibrant cities, cultural attractions, and exciting experiences.','Thailand combines island beaches, historic temples and lively cities.','Discover beautiful beaches, vibrant cities, cultural attractions and exciting experiences.','Generally November to February (cooler, drier months).','Check passport validity, visa and entry requirements before travelling.','assets/images/placeholders/thailand.svg','assets/images/placeholders/thailand-2.svg',0,9,'Thailand Tour Packages | Yatrawin','Discover beaches, vibrant cities and cultural attractions with Yatrawin Thailand holidays.'),
 (10,'Singapore','singapore','Singapore',NULL,'international','Explore a modern city filled with iconic attractions, beautiful gardens, and exciting entertainment.','Singapore is a compact, modern city-state known for its gardens, skyline and attractions.','Explore a modern city filled with iconic attractions, beautiful gardens and exciting entertainment.','Generally February to April; the city is warm year-round.','Check passport validity and entry requirements before travelling.','assets/images/placeholders/singapore.svg','assets/images/placeholders/singapore-2.svg',0,10,'Singapore Tour Packages | Yatrawin','Explore a modern city of iconic attractions and gardens with Yatrawin Singapore holidays.');

INSERT INTO destination_images (destination_id, image, alt_text, sort_order)
SELECT d.id, CONCAT('assets/images/placeholders/', d.slug, v.suffix, '.svg'), CONCAT(d.name, ' travel scene ', v.n), v.n
FROM destinations d JOIN (SELECT 1 n, '' suffix UNION ALL SELECT 2,'-2' UNION ALL SELECT 3,'-3') v;

INSERT INTO destination_attractions (destination_id, type, title, description, sort_order) VALUES
 (1,'attraction','Solang Valley','Mountain valley popular for views and seasonal activities.',1),
 (1,'attraction','Hadimba Temple','Wooden temple set among cedar forest.',2),
 (1,'attraction','Old Manali','Cafés, lanes and riverside walks.',3),
 (1,'activity','Mountain sightseeing','Enjoy scenic drives and viewpoints.',1),
 (1,'activity','Optional adventure activities','Subject to season, availability and safety requirements.',2),
 (2,'attraction','The Ridge and Mall Road','Open promenade and shopping street at the heart of town.',1),
 (2,'attraction','Christ Church','Landmark colonial-era church on the Ridge.',2),
 (2,'attraction','Jakhu Temple','Hilltop temple with panoramic views.',3),
 (2,'activity','Heritage walk','Stroll through the old town.',1),
 (2,'activity','Local sightseeing','Visit viewpoints and markets.',2),
 (3,'attraction','Parvati River','Riverside views at the heart of the valley.',1),
 (3,'attraction','Manikaran','Nearby pilgrimage town in the valley.',2),
 (3,'attraction','Chalal Village','Quiet village reached by a riverside walk.',3),
 (3,'activity','Riverside walks','Gentle trails along the valley.',1),
 (3,'activity','Nature photography','Forests, river and mountain light.',2),
 (4,'attraction','Dal Lake','Famous lake in Srinagar known for shikara rides.',1),
 (4,'attraction','Mughal Gardens','Terraced gardens with views of the lake.',2),
 (4,'attraction','Gulmarg','Meadow and mountain resort area.',3),
 (4,'activity','Shikara ride','Boat ride on the lake.',1),
 (4,'activity','Valley sightseeing','Scenic drives through the valley.',2),
 (5,'attraction','Amber Fort','Hilltop fort palace outside the city.',1),
 (5,'attraction','City Palace','Palace complex in the old city.',2),
 (5,'attraction','Hawa Mahal','Pink sandstone palace facade.',3),
 (5,'activity','Bazaar shopping','Textiles, jewellery and handicrafts.',1),
 (5,'activity','Heritage sightseeing','Forts and palaces.',2),
 (6,'attraction','Ubud','Cultural town surrounded by rice terraces.',1),
 (6,'attraction','Uluwatu Temple','Clifftop sea temple.',2),
 (6,'attraction','Tegallalang Rice Terraces','Terraced rice fields.',3),
 (6,'activity','Beach time','Relax on the coast.',1),
 (6,'activity','Cultural experiences','Temples, dance and crafts.',2),
 (7,'attraction','Burj Khalifa','Tallest building in the world.',1),
 (7,'attraction','Dubai Marina','Waterfront district with promenade.',2),
 (7,'attraction','Old Dubai and souks','Traditional markets and creek.',3),
 (7,'activity','Desert safari','Dune experiences, subject to operator availability.',1),
 (7,'activity','Shopping','Malls and markets.',2),
 (8,'attraction','Malé','Capital city of the Maldives.',1),
 (8,'attraction','Coral reefs and lagoons','Snorkelling and sea views.',2),
 (8,'attraction','Resort islands','Private island stays.',3),
 (8,'activity','Snorkelling','Explore reef life.',1),
 (8,'activity','Sunset cruise','Evening cruise on the water.',2),
 (9,'attraction','Bangkok','Temples, markets and city life.',1),
 (9,'attraction','Phuket','Island beaches and bays.',2),
 (9,'attraction','Pattaya','Beach city and island trips.',3),
 (9,'activity','Island hopping','Boat trips to nearby islands.',1),
 (9,'activity','Street food and markets','Local flavours.',2),
 (10,'attraction','Gardens by the Bay','Futuristic garden park.',1),
 (10,'attraction','Marina Bay','Skyline and waterfront.',2),
 (10,'attraction','Sentosa Island','Beaches and attractions.',3),
 (10,'activity','City sightseeing','Iconic landmarks.',1),
 (10,'activity','Family attractions','Theme parks and wildlife parks.',2);

INSERT INTO tours (id, destination_id, category_id, title, slug, short_description, overview, duration_days, duration_nights, starting_price, is_group_tour, is_featured, accommodation, important_info, cover_image, status, seo_title, meta_description) VALUES
 (1,1,1,'Manali Group Tour','manali-group-tour','Mountains, memories and adventures in the Himalayas with fellow travellers.','Discover the breathtaking beauty of Manali with an exciting holiday experience. Surrounded by majestic mountains, lush green valleys, scenic landscapes and beautiful rivers, Manali is a perfect destination for adventure, relaxation and unforgettable memories. Whether you are travelling with friends, family or fellow explorers, experience the magic of the mountains with Yatrawin.',5,4,NULL,1,1,'Hotel details to be confirmed for each departure.','Tour schedules may change due to weather or operational conditions. Adventure activities are subject to availability and local safety requirements. Hotel accommodation is subject to package availability. Please review the final package details before booking.','assets/images/placeholders/manali.svg','published','Manali Group Tour Package | Explore Manali with Yatrawin','Join a Yatrawin Manali group tour: mountain landscapes, local sightseeing and optional adventure activities.'),
 (2,2,3,'Shimla Hills Family Escape','shimla-hills-family-escape','A relaxed hill-station holiday with colonial charm and mountain views.','Enjoy a comfortable family holiday in Shimla with sightseeing, pleasant surroundings and time to relax.',5,4,NULL,0,1,'Hotel details to be confirmed.','Tour schedules may change due to weather or operational conditions. Please review the final package details before booking.','assets/images/placeholders/shimla.svg','published','Shimla Family Holiday Package | Yatrawin','A comfortable Shimla holiday for families with sightseeing and mountain views.'),
 (3,3,2,'Kasol Parvati Valley Adventure','kasol-parvati-valley-adventure','Find your peace in the mountains with valley walks and riverside views.','Explore the Parvati Valley with riverside views, scenic walks and peaceful mountain surroundings.',5,4,NULL,1,1,'Hotel or stay details to be confirmed.','Adventure activities are subject to availability and local safety requirements. Weather may affect plans.','assets/images/placeholders/kasol.svg','published','Kasol Parvati Valley Tour | Yatrawin','Explore the Parvati Valley with Yatrawin: riverside views, scenic walks and mountain peace.'),
 (4,4,4,'Kashmir Valley Holiday','kashmir-valley-holiday','Lakes, valleys and snow-covered landscapes for couples and honeymooners.','Discover breathtaking valleys and beautiful lakes on a holiday designed for special moments.',5,4,NULL,0,1,'Hotel or houseboat details to be confirmed.','Please check current travel advisories and document requirements. Itineraries may change due to weather or local conditions.','assets/images/placeholders/kashmir.svg','published','Kashmir Honeymoon & Couple Package | Yatrawin','Lakes, valleys and snow landscapes: a Kashmir holiday for couples with Yatrawin.'),
 (5,6,5,'Bali Tropical Getaway','bali-tropical-getaway','Tropical beaches, resort stays and cultural experiences in Bali.','Relax on tropical beaches, stay in beautiful resorts and experience Balinese culture.',5,4,NULL,0,1,'Resort details to be confirmed.','Check passport validity and visa requirements. International airfare is not included unless specified.','assets/images/placeholders/bali.svg','published','Bali Luxury Holiday Package | Yatrawin','Tropical beaches, resorts and culture: a Bali luxury holiday with Yatrawin.'),
 (6,7,3,'Dubai City & Desert Holiday','dubai-city-desert-holiday','Modern architecture, shopping and desert adventures in Dubai.','Explore modern architecture, luxury shopping and desert adventures on a well-planned city holiday.',5,4,NULL,0,1,'Hotel details to be confirmed.','Check passport validity and visa requirements. International airfare is not included unless specified.','assets/images/placeholders/dubai.svg','published','Dubai Family Holiday Package | Yatrawin','Skyline, shopping and desert adventure: a Dubai holiday package from Yatrawin.');

INSERT INTO tour_images (tour_id, image, alt_text, sort_order)
SELECT t.id, CONCAT('assets/images/placeholders/', d.slug, v.suffix, '.svg'), CONCAT(t.title, ' image ', v.n), v.n
FROM tours t JOIN destinations d ON d.id = t.destination_id
JOIN (SELECT 1 n, '' suffix UNION ALL SELECT 2,'-2' UNION ALL SELECT 3,'-3') v;

INSERT INTO tour_highlights (tour_id, text, sort_order)
SELECT t.id, CONCAT(REPLACE(v.text,'{d}',d.name)), v.n
FROM tours t JOIN destinations d ON d.id = t.destination_id
JOIN (SELECT 1 n, 'Explore the scenic beauty of {d}.' text UNION ALL SELECT 2,'Discover beautiful landscapes and local sights.' UNION ALL SELECT 3,'Enjoy local sightseeing experiences.' UNION ALL SELECT 4,'Experience optional activities, subject to availability.' UNION ALL SELECT 5,'Capture unforgettable holiday memories.' UNION ALL SELECT 6,'Enjoy comfortable accommodation.') v;

INSERT INTO tour_itineraries (tour_id, day_number, title, description)
SELECT t.id, v.n, REPLACE(v.title,'{d}',d.name), REPLACE(v.descr,'{d}',d.name)
FROM tours t JOIN destinations d ON d.id = t.destination_id
JOIN (
 SELECT 1 n, 'Arrival in {d}' title, 'Arrive in {d} and enjoy the beautiful surroundings. Complete your hotel check-in and spend the rest of the day relaxing or exploring nearby attractions.' descr
 UNION ALL SELECT 2,'Explore {d}','Discover popular attractions, scenic locations, local markets and the charm of {d}.'
 UNION ALL SELECT 3,'Adventure & Exploration','Enjoy optional experiences and explore the natural beauty of the surrounding region.'
 UNION ALL SELECT 4,'Leisure & Local Experiences','Spend time enjoying the destination at your own pace, explore local attractions and make the most of your holiday.'
 UNION ALL SELECT 5,'Departure','Enjoy breakfast, complete your check-out, and depart with beautiful memories of your {d} holiday.'
) v;

INSERT INTO tour_inclusions (tour_id, text, sort_order)
SELECT t.id, v.text, v.n FROM tours t JOIN (
 SELECT 1 n, 'Accommodation as per the selected package.' text UNION ALL SELECT 2,'Meals as mentioned in the package.' UNION ALL SELECT 3,'Transportation as specified.' UNION ALL SELECT 4,'Sightseeing as per the itinerary.' UNION ALL SELECT 5,'Travel assistance as specified.') v;

INSERT INTO tour_exclusions (tour_id, text, sort_order)
SELECT t.id, v.text, v.n FROM tours t JOIN (
 SELECT 1 n, 'Airfare or train tickets unless specified.' text UNION ALL SELECT 2,'Personal expenses.' UNION ALL SELECT 3,'Optional adventure activities unless included.' UNION ALL SELECT 4,'Additional meals and beverages.' UNION ALL SELECT 5,'Anything not specifically mentioned under inclusions.') v;

INSERT INTO faqs (category, question, answer, sort_order) VALUES
 ('general','What is Yatrawin?','Yatrawin is a travel and tourism company offering group tours, customized itineraries, holiday packages, hotel booking assistance, and travel experiences.',1),
 ('tour-packages','What types of tours does Yatrawin offer?','We offer group tours, adventure trips, customized holidays, family vacations, couple holidays, and luxury travel experiences.',2),
 ('tour-packages','Does Yatrawin offer domestic and international tours?','Yes. Yatrawin offers travel experiences for domestic and international destinations. Please explore our available packages for current options.',3),
 ('tour-packages','Can I plan a customized trip?','Yes. You can share your destination, travel dates, number of travellers, and preferences to enquire about a customized itinerary.',4),
 ('booking','How can I book a tour?','Select your preferred tour package, enter the required traveller details, review your booking summary, and submit your booking request. Our team will then confirm availability.',5),
 ('booking','Can I book a tour for my family or friends?','Yes. You can make a booking for multiple travellers by providing the required details during the booking process.',6),
 ('group-tours','Can I join a group tour alone?','Yes. You can enquire about available group departures and join a suitable tour as a solo traveller.',7),
 ('booking','How will I receive my booking confirmation?','After your booking is confirmed by Yatrawin, the relevant details will be shared through your registered contact information.',8),
 ('payments','What payment methods are available?','Available payment methods will be communicated by our team when your booking request is reviewed.',9),
 ('payments','What should I do if my payment fails?','Check your payment status before trying again. If the amount has been deducted but your booking is not confirmed, contact our support team with your transaction details.',10),
 ('tour-packages','Are hotels included in tour packages?','Hotel accommodation depends on the selected package. Please review the inclusions before booking.',11),
 ('tour-packages','Are meals and transportation included?','Meals and transportation depend on the specific package. Check the tour details for complete information.',12),
 ('travel-information','Can the itinerary change?','Travel itineraries may change due to weather, operational requirements, local conditions, or other circumstances. Any applicable changes will be communicated.',13),
 ('travel-information','Can I request special travel arrangements?','You can share special requirements during your enquiry or booking. Arrangements will depend on availability and confirmation.',14),
 ('cancellation-refunds','How do I cancel a booking?','Submit cancellation requests through Yatrawin''s official contact channels. Applicable charges and deadlines depend on the package and supplier conditions.',15);

INSERT INTO blog_categories (name, slug) VALUES ('Travel Guides','travel-guides'),('Travel Tips','travel-tips');

INSERT INTO gallery (title, image, alt_text, category, sort_order)
SELECT d.name, CONCAT('assets/images/placeholders/', d.slug, '-3.svg'), CONCAT(d.name, ' travel scene'), d.region_type, d.sort_order
FROM destinations d WHERE d.id <= 8;

-- ============ PHOTOGRAPHY (licensed template images in assets/images/photos) ============
UPDATE destinations SET card_image='assets/images/photos/snow-trail.webp', hero_image='assets/images/photos/snow-valley.webp' WHERE id=1;
DELETE FROM destination_images WHERE destination_id=1;
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (1,'assets/images/photos/snow-trail.webp','Hiker walking a snowy mountain trail near Manali',1);
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (1,'assets/images/photos/snow-valley.webp','Trekker crossing a snowy mountain valley',2);
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (1,'assets/images/photos/snow-summit.webp','Climber above the clouds on a snow-covered summit',3);
UPDATE destinations SET card_image='assets/images/photos/viewpoint.webp', hero_image='assets/images/photos/rocky-peak.webp' WHERE id=2;
DELETE FROM destination_images WHERE destination_id=2;
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (2,'assets/images/photos/viewpoint.webp','Traveller admiring the hills from a rocky viewpoint',1);
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (2,'assets/images/photos/rocky-peak.webp','Sharp mountain peak under a clear sky',2);
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (2,'assets/images/photos/summit-traveler.webp','Traveller resting in the mountains',3);
UPDATE destinations SET card_image='assets/images/photos/mountain-trail.webp', hero_image='assets/images/photos/summit-silhouette.webp' WHERE id=3;
DELETE FROM destination_images WHERE destination_id=3;
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (3,'assets/images/photos/mountain-trail.webp','Backpacker walking a mountain trail in the valley',1);
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (3,'assets/images/photos/summit-silhouette.webp','Trekker on a summit against the sky',2);
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (3,'assets/images/photos/hiker-poles.webp','Hiker with trekking poles on a mountain path',3);
UPDATE destinations SET card_image='assets/images/photos/lake-trekker.webp', hero_image='assets/images/photos/lake-hiker.webp' WHERE id=4;
DELETE FROM destination_images WHERE destination_id=4;
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (4,'assets/images/photos/lake-trekker.webp','Hiker overlooking a mountain lake',1);
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (4,'assets/images/photos/lake-hiker.webp','Mountain lake and valley seen from a ridge',2);
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (4,'assets/images/photos/alpine-trekker.webp','Trekker on an alpine trail beneath snow peaks',3);
UPDATE destinations SET card_image='assets/images/photos/thatched-pier.webp', hero_image='assets/images/photos/island-pier.webp' WHERE id=6;
DELETE FROM destination_images WHERE destination_id=6;
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (6,'assets/images/photos/thatched-pier.webp','Thatched-roof hut at the end of a wooden pier',1);
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (6,'assets/images/photos/island-pier.webp','Wooden pier leading to a tropical island',2);
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (6,'assets/images/photos/island-beach.webp','Traveller overlooking a tropical island beach',3);
UPDATE destinations SET card_image='assets/images/photos/maldives-jetty.webp', hero_image='assets/images/photos/overwater-restaurant.webp' WHERE id=8;
DELETE FROM destination_images WHERE destination_id=8;
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (8,'assets/images/photos/maldives-jetty.webp','Overwater villas along a jetty over turquoise water',1);
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (8,'assets/images/photos/overwater-restaurant.webp','Overwater restaurant in a tropical lagoon',2);
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (8,'assets/images/photos/lagoon-boat.webp','Wooden boat in a turquoise lagoon',3);
UPDATE destinations SET card_image='assets/images/photos/krabi-rock-boats.webp', hero_image='assets/images/photos/karst-traveler.webp' WHERE id=9;
DELETE FROM destination_images WHERE destination_id=9;
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (9,'assets/images/photos/krabi-rock-boats.webp','Limestone rock and longtail boats on a Thai beach',1);
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (9,'assets/images/photos/karst-traveler.webp','Traveller beside a limestone karst formation',2);
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (9,'assets/images/photos/beach-traveler.webp','Traveller enjoying a beach adventure',3);
UPDATE tours SET cover_image=(SELECT card_image FROM destinations WHERE id=1) WHERE id=1;
DELETE FROM tour_images WHERE tour_id=1;
INSERT INTO tour_images (tour_id,image,alt_text,sort_order) SELECT 1, image, alt_text, sort_order FROM destination_images WHERE destination_id=1;
UPDATE tours SET cover_image=(SELECT card_image FROM destinations WHERE id=2) WHERE id=2;
DELETE FROM tour_images WHERE tour_id=2;
INSERT INTO tour_images (tour_id,image,alt_text,sort_order) SELECT 2, image, alt_text, sort_order FROM destination_images WHERE destination_id=2;
UPDATE tours SET cover_image=(SELECT card_image FROM destinations WHERE id=3) WHERE id=3;
DELETE FROM tour_images WHERE tour_id=3;
INSERT INTO tour_images (tour_id,image,alt_text,sort_order) SELECT 3, image, alt_text, sort_order FROM destination_images WHERE destination_id=3;
UPDATE tours SET cover_image=(SELECT card_image FROM destinations WHERE id=4) WHERE id=4;
DELETE FROM tour_images WHERE tour_id=4;
INSERT INTO tour_images (tour_id,image,alt_text,sort_order) SELECT 4, image, alt_text, sort_order FROM destination_images WHERE destination_id=4;
UPDATE tours SET cover_image=(SELECT card_image FROM destinations WHERE id=6) WHERE id=5;
DELETE FROM tour_images WHERE tour_id=5;
INSERT INTO tour_images (tour_id,image,alt_text,sort_order) SELECT 5, image, alt_text, sort_order FROM destination_images WHERE destination_id=6;
UPDATE gallery SET image='assets/images/photos/snow-summit.webp', alt_text='Climber above the clouds on a snow-covered summit' WHERE image='assets/images/placeholders/manali-3.svg';
UPDATE gallery SET image='assets/images/photos/summit-traveler.webp', alt_text='Traveller resting in the mountains' WHERE image='assets/images/placeholders/shimla-3.svg';
UPDATE gallery SET image='assets/images/photos/hiker-poles.webp', alt_text='Hiker with trekking poles on a mountain path' WHERE image='assets/images/placeholders/kasol-3.svg';
UPDATE gallery SET image='assets/images/photos/alpine-trekker.webp', alt_text='Trekker on an alpine trail beneath snow peaks' WHERE image='assets/images/placeholders/kashmir-3.svg';
UPDATE gallery SET image='assets/images/photos/island-beach.webp', alt_text='Traveller overlooking a tropical island beach' WHERE image='assets/images/placeholders/bali-3.svg';
UPDATE gallery SET image='assets/images/photos/lagoon-boat.webp', alt_text='Wooden boat in a turquoise lagoon' WHERE image='assets/images/placeholders/maldives-3.svg';
UPDATE gallery SET image='assets/images/photos/beach-traveler.webp', alt_text='Traveller enjoying a beach adventure' WHERE image='assets/images/placeholders/thailand-3.svg';

-- ============ PHOTOGRAPHY (Wikimedia Commons: Jaipur, Dubai, Singapore; credits in includes/image-credits.php) ============
UPDATE destinations SET card_image='assets/images/photos/jaipur-hawa-mahal.webp', hero_image='assets/images/photos/jaipur-amber-fort.webp' WHERE id=5;
DELETE FROM destination_images WHERE destination_id=5;
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (5,'assets/images/photos/jaipur-hawa-mahal.webp','Hawa Mahal, Jaipur',1);
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (5,'assets/images/photos/jaipur-amber-fort.webp','Amber Fort reflected in Maota Lake, Jaipur',2);
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (5,'assets/images/photos/jaipur-jal-mahal.webp','Jal Mahal in Man Sagar Lake, Jaipur',3);
UPDATE gallery SET image='assets/images/photos/jaipur-jal-mahal.webp', alt_text='Jal Mahal in Man Sagar Lake, Jaipur' WHERE image='assets/images/placeholders/jaipur-3.svg';
UPDATE destinations SET card_image='assets/images/photos/dubai-marina.webp', hero_image='assets/images/photos/dubai-skyline-aerial.webp' WHERE id=7;
DELETE FROM destination_images WHERE destination_id=7;
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (7,'assets/images/photos/dubai-marina.webp','Dubai Marina skyline',1);
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (7,'assets/images/photos/dubai-skyline-aerial.webp','Aerial view of the Dubai skyline with Burj Khalifa',2);
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (7,'assets/images/photos/dubai-burj-dusk.webp','Burj Khalifa and downtown Dubai at dusk',3);
UPDATE gallery SET image='assets/images/photos/dubai-burj-dusk.webp', alt_text='Burj Khalifa and downtown Dubai at dusk' WHERE image='assets/images/placeholders/dubai-3.svg';
UPDATE destinations SET card_image='assets/images/photos/singapore-marina-bay.webp', hero_image='assets/images/photos/singapore-bay-twilight.webp' WHERE id=10;
DELETE FROM destination_images WHERE destination_id=10;
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (10,'assets/images/photos/singapore-marina-bay.webp','Marina Bay Sands at blue hour, Singapore',1);
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (10,'assets/images/photos/singapore-bay-twilight.webp','Marina Bay, Singapore at twilight',2);
INSERT INTO destination_images (destination_id,image,alt_text,sort_order) VALUES (10,'assets/images/photos/singapore-supertrees.webp','Supertree Grove and fountains, Gardens by the Bay, Singapore',3);
UPDATE gallery SET image='assets/images/photos/singapore-supertrees.webp', alt_text='Supertree Grove and fountains, Gardens by the Bay, Singapore' WHERE image='assets/images/placeholders/singapore-3.svg';
UPDATE tours SET cover_image=(SELECT card_image FROM destinations WHERE id=7) WHERE id=6;
DELETE FROM tour_images WHERE tour_id=6;
INSERT INTO tour_images (tour_id,image,alt_text,sort_order) SELECT 6, image, alt_text, sort_order FROM destination_images WHERE destination_id=7;

-- New tour packages. Safe to run more than once; does not touch bookings, enquiries, admins or settings.
SET NAMES utf8mb4;
INSERT IGNORE INTO destinations (name,slug,country,state,region_type,short_description,introduction,card_image,hero_image,is_featured,sort_order) VALUES ('Jim Corbett','jim-corbett','India','Uttarakhand','india','Jungle safaris, riverside stays and the nearby lakes of Nainital.','Jim Corbett is known for its forests, wildlife safaris and the Himalayan foothills, with Nainital a short drive away.','assets/images/photos/corbett-tiger.webp','assets/images/photos/corbett-tiger.webp',1,11);
INSERT IGNORE INTO tours (destination_id,category_id,title,slug,short_description,overview,duration_days,duration_nights,is_featured,important_info,cover_image,status) SELECT id,2,'Tirthan Valley & Serolsar Lake Trek','tirthan-valley-serolsar-lake-trek','Walk through oak and deodar forest to the quiet Serolsar Lake, with time to unwind in the Tirthan Valley.','Walk through oak and deodar forest to the quiet Serolsar Lake, with time to unwind in the Tirthan Valley.',3,2,1,'This itinerary is indicative and may change with weather and local conditions. Contact us to confirm inclusions and price.','assets/images/photos/serolsar-lake.webp','published' FROM destinations WHERE slug='manali';
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,1,'Arrive in Tirthan Valley and settle in by the river' FROM tours t WHERE slug='tirthan-valley-serolsar-lake-trek' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=1);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,2,'Drive to Jalori Pass and trek to Serolsar Lake' FROM tours t WHERE slug='tirthan-valley-serolsar-lake-trek' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=2);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,3,'Easy morning walk and departure' FROM tours t WHERE slug='tirthan-valley-serolsar-lake-trek' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=3);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Forest trail from Jalori Pass',1 FROM tours t WHERE slug='tirthan-valley-serolsar-lake-trek' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=1);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Serolsar Lake',2 FROM tours t WHERE slug='tirthan-valley-serolsar-lake-trek' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=2);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Riverside time in Tirthan Valley',3 FROM tours t WHERE slug='tirthan-valley-serolsar-lake-trek' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=3);
INSERT IGNORE INTO tours (destination_id,category_id,title,slug,short_description,overview,duration_days,duration_nights,is_featured,important_info,cover_image,status) SELECT id,2,'Tosh & Kheerganga Trek','tosh-kheerganga-trek','A Parvati Valley trail from the village of Tosh to the meadows and hot spring of Kheerganga.','A Parvati Valley trail from the village of Tosh to the meadows and hot spring of Kheerganga.',4,3,1,'This itinerary is indicative and may change with weather and local conditions. Contact us to confirm inclusions and price.','assets/images/photos/kheerganga-camps.webp','published' FROM destinations WHERE slug='manali';
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,1,'Arrive in Kasol and drive to Tosh' FROM tours t WHERE slug='tosh-kheerganga-trek' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=1);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,2,'Explore Tosh village and start towards Kheerganga' FROM tours t WHERE slug='tosh-kheerganga-trek' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=2);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,3,'Morning at Kheerganga and trek back down' FROM tours t WHERE slug='tosh-kheerganga-trek' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=3);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,4,'Return to Kasol and departure' FROM tours t WHERE slug='tosh-kheerganga-trek' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=4);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Tosh village views',1 FROM tours t WHERE slug='tosh-kheerganga-trek' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=1);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Kheerganga meadows',2 FROM tours t WHERE slug='tosh-kheerganga-trek' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=2);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Natural hot spring',3 FROM tours t WHERE slug='tosh-kheerganga-trek' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=3);
INSERT IGNORE INTO tours (destination_id,category_id,title,slug,short_description,overview,duration_days,duration_nights,is_featured,important_info,cover_image,status) SELECT id,2,'Prashar Lake Trek','prashar-lake-trek','A short Himalayan trek to Prashar Lake, its floating island and the old wooden temple beside it.','A short Himalayan trek to Prashar Lake, its floating island and the old wooden temple beside it.',3,2,1,'This itinerary is indicative and may change with weather and local conditions. Contact us to confirm inclusions and price.','assets/images/photos/prashar-lake.webp','published' FROM destinations WHERE slug='manali';
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,1,'Arrive in Mandi district and drive to the trail head' FROM tours t WHERE slug='prashar-lake-trek' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=1);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,2,'Trek to Prashar Lake and visit the temple' FROM tours t WHERE slug='prashar-lake-trek' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=2);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,3,'Sunrise by the lake, descent and departure' FROM tours t WHERE slug='prashar-lake-trek' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=3);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Prashar Lake and floating island',1 FROM tours t WHERE slug='prashar-lake-trek' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=1);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Wooden temple',2 FROM tours t WHERE slug='prashar-lake-trek' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=2);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Wide Himalayan views',3 FROM tours t WHERE slug='prashar-lake-trek' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=3);
INSERT IGNORE INTO tours (destination_id,category_id,title,slug,short_description,overview,duration_days,duration_nights,is_featured,important_info,cover_image,status) SELECT id,3,'Manali Weekend Getaway by Volvo','manali-weekend-by-volvo','A compact Manali break with comfortable Volvo coach travel, Solang Valley and an evening on Mall Road.','A compact Manali break with comfortable Volvo coach travel, Solang Valley and an evening on Mall Road.',3,2,1,'This itinerary is indicative and may change with weather and local conditions. Contact us to confirm inclusions and price.','assets/images/photos/solang-valley.webp','published' FROM destinations WHERE slug='manali';
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,1,'Arrive in Manali, Hadimba Temple and Mall Road' FROM tours t WHERE slug='manali-weekend-by-volvo' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=1);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,2,'Day trip to Solang Valley' FROM tours t WHERE slug='manali-weekend-by-volvo' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=2);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,3,'Old Manali and departure' FROM tours t WHERE slug='manali-weekend-by-volvo' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=3);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Volvo coach journey',1 FROM tours t WHERE slug='manali-weekend-by-volvo' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=1);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Solang Valley',2 FROM tours t WHERE slug='manali-weekend-by-volvo' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=2);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Hadimba Temple',3 FROM tours t WHERE slug='manali-weekend-by-volvo' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=3);
INSERT IGNORE INTO tours (destination_id,category_id,title,slug,short_description,overview,duration_days,duration_nights,is_featured,important_info,cover_image,status) SELECT id,3,'Manali Family Holiday','manali-family-holiday','Easy-paced days in Manali for all ages: temples, valley views, hot springs and time to relax.','Easy-paced days in Manali for all ages: temples, valley views, hot springs and time to relax.',4,3,1,'This itinerary is indicative and may change with weather and local conditions. Contact us to confirm inclusions and price.','assets/images/photos/snow-valley.webp','published' FROM destinations WHERE slug='manali';
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,1,'Arrive in Manali and rest' FROM tours t WHERE slug='manali-family-holiday' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=1);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,2,'Hadimba Temple, Vashisht and Old Manali' FROM tours t WHERE slug='manali-family-holiday' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=2);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,3,'Solang Valley excursion' FROM tours t WHERE slug='manali-family-holiday' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=3);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,4,'Leisure morning and departure' FROM tours t WHERE slug='manali-family-holiday' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=4);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Family-friendly pace',1 FROM tours t WHERE slug='manali-family-holiday' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=1);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Solang Valley',2 FROM tours t WHERE slug='manali-family-holiday' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=2);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Vashisht hot springs',3 FROM tours t WHERE slug='manali-family-holiday' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=3);
INSERT IGNORE INTO tours (destination_id,category_id,title,slug,short_description,overview,duration_days,duration_nights,is_featured,important_info,cover_image,status) SELECT id,3,'Kashmir Family Holiday','kashmir-family-holiday','Srinagar, Gulmarg and Pahalgam in one family trip, with a shikara ride on Dal Lake.','Srinagar, Gulmarg and Pahalgam in one family trip, with a shikara ride on Dal Lake.',5,4,1,'This itinerary is indicative and may change with weather and local conditions. Contact us to confirm inclusions and price.','assets/images/photos/dal-lake-shikara.webp','published' FROM destinations WHERE slug='kashmir';
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,1,'Arrive in Srinagar, shikara ride on Dal Lake' FROM tours t WHERE slug='kashmir-family-holiday' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=1);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,2,'Day trip to Gulmarg' FROM tours t WHERE slug='kashmir-family-holiday' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=2);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,3,'Drive to Pahalgam' FROM tours t WHERE slug='kashmir-family-holiday' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=3);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,4,'Pahalgam valleys and return to Srinagar' FROM tours t WHERE slug='kashmir-family-holiday' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=4);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,5,'Departure' FROM tours t WHERE slug='kashmir-family-holiday' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=5);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Dal Lake shikara ride',1 FROM tours t WHERE slug='kashmir-family-holiday' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=1);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Gulmarg',2 FROM tours t WHERE slug='kashmir-family-holiday' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=2);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Pahalgam',3 FROM tours t WHERE slug='kashmir-family-holiday' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=3);
INSERT IGNORE INTO tours (destination_id,category_id,title,slug,short_description,overview,duration_days,duration_nights,is_featured,important_info,cover_image,status) SELECT id,4,'Kashmir Honeymoon Escape','kashmir-honeymoon-escape','A romantic week-in-the-valley feel: lake mornings, Mughal gardens and mountain drives for two.','A romantic week-in-the-valley feel: lake mornings, Mughal gardens and mountain drives for two.',6,5,1,'This itinerary is indicative and may change with weather and local conditions. Contact us to confirm inclusions and price.','assets/images/photos/dal-lake-winter.webp','published' FROM destinations WHERE slug='kashmir';
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,1,'Arrive in Srinagar and relax by the lake' FROM tours t WHERE slug='kashmir-honeymoon-escape' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=1);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,2,'Mughal gardens and old city' FROM tours t WHERE slug='kashmir-honeymoon-escape' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=2);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,3,'Day in Gulmarg' FROM tours t WHERE slug='kashmir-honeymoon-escape' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=3);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,4,'Drive to Pahalgam' FROM tours t WHERE slug='kashmir-honeymoon-escape' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=4);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,5,'Return to Srinagar with a shikara evening' FROM tours t WHERE slug='kashmir-honeymoon-escape' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=5);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,6,'Departure' FROM tours t WHERE slug='kashmir-honeymoon-escape' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=6);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Time on Dal Lake',1 FROM tours t WHERE slug='kashmir-honeymoon-escape' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=1);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Mughal gardens',2 FROM tours t WHERE slug='kashmir-honeymoon-escape' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=2);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Gulmarg and Pahalgam',3 FROM tours t WHERE slug='kashmir-honeymoon-escape' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=3);
INSERT IGNORE INTO tours (destination_id,category_id,title,slug,short_description,overview,duration_days,duration_nights,is_featured,important_info,cover_image,status) SELECT id,4,'Magical Kashmir Honeymoon','magical-kashmir-honeymoon','Our longest Kashmir honeymoon, adding Sonamarg and slow days to Srinagar, Gulmarg and Pahalgam.','Our longest Kashmir honeymoon, adding Sonamarg and slow days to Srinagar, Gulmarg and Pahalgam.',7,6,1,'This itinerary is indicative and may change with weather and local conditions. Contact us to confirm inclusions and price.','assets/images/photos/gulmarg-snow.webp','published' FROM destinations WHERE slug='kashmir';
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,1,'Arrive in Srinagar' FROM tours t WHERE slug='magical-kashmir-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=1);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,2,'Mughal gardens and Dal Lake' FROM tours t WHERE slug='magical-kashmir-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=2);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,3,'Day trip to Sonamarg' FROM tours t WHERE slug='magical-kashmir-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=3);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,4,'Stay in Gulmarg' FROM tours t WHERE slug='magical-kashmir-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=4);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,5,'Drive to Pahalgam' FROM tours t WHERE slug='magical-kashmir-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=5);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,6,'Return to Srinagar' FROM tours t WHERE slug='magical-kashmir-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=6);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,7,'Departure' FROM tours t WHERE slug='magical-kashmir-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=7);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Sonamarg',1 FROM tours t WHERE slug='magical-kashmir-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=1);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Gulmarg stay',2 FROM tours t WHERE slug='magical-kashmir-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=2);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Unhurried itinerary',3 FROM tours t WHERE slug='magical-kashmir-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=3);
INSERT IGNORE INTO tours (destination_id,category_id,title,slug,short_description,overview,duration_days,duration_nights,is_featured,important_info,cover_image,status) SELECT id,2,'Jim Corbett Wildlife Safari','jim-corbett-tiger-safari','Safaris through the forests of Jim Corbett, with riverside time between drives.','Safaris through the forests of Jim Corbett, with riverside time between drives.',3,2,1,'This itinerary is indicative and may change with weather and local conditions. Contact us to confirm inclusions and price.','assets/images/photos/corbett-tiger.webp','published' FROM destinations WHERE slug='jim-corbett';
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,1,'Arrive at Corbett and relax' FROM tours t WHERE slug='jim-corbett-tiger-safari' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=1);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,2,'Jungle safari and riverside walk' FROM tours t WHERE slug='jim-corbett-tiger-safari' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=2);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,3,'Morning at leisure and departure' FROM tours t WHERE slug='jim-corbett-tiger-safari' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=3);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Jungle safari',1 FROM tours t WHERE slug='jim-corbett-tiger-safari' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=1);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Kosi River',2 FROM tours t WHERE slug='jim-corbett-tiger-safari' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=2);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Birdlife',3 FROM tours t WHERE slug='jim-corbett-tiger-safari' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=3);
INSERT IGNORE INTO tours (destination_id,category_id,title,slug,short_description,overview,duration_days,duration_nights,is_featured,important_info,cover_image,status) SELECT id,3,'Nainital Lake City Holiday','nainital-lake-holiday','Boating on Naini Lake, viewpoints and nearby lakes in a relaxed hill-station break.','Boating on Naini Lake, viewpoints and nearby lakes in a relaxed hill-station break.',4,3,1,'This itinerary is indicative and may change with weather and local conditions. Contact us to confirm inclusions and price.','assets/images/photos/nainital-boats.webp','published' FROM destinations WHERE slug='jim-corbett';
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,1,'Arrive in Nainital and stroll the Mall Road' FROM tours t WHERE slug='nainital-lake-holiday' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=1);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,2,'Boating, Naina Devi Temple and viewpoints' FROM tours t WHERE slug='nainital-lake-holiday' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=2);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,3,'Excursion to Bhimtal and nearby lakes' FROM tours t WHERE slug='nainital-lake-holiday' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=3);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,4,'Departure' FROM tours t WHERE slug='nainital-lake-holiday' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=4);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Boating on Naini Lake',1 FROM tours t WHERE slug='nainital-lake-holiday' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=1);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Naina Devi Temple',2 FROM tours t WHERE slug='nainital-lake-holiday' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=2);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Bhimtal',3 FROM tours t WHERE slug='nainital-lake-holiday' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=3);
INSERT IGNORE INTO tours (destination_id,category_id,title,slug,short_description,overview,duration_days,duration_nights,is_featured,important_info,cover_image,status) SELECT id,3,'Nainital & Jim Corbett Tour','nainital-jim-corbett-tour','Lakes and wildlife together: hill-station days in Nainital followed by safaris at Corbett.','Lakes and wildlife together: hill-station days in Nainital followed by safaris at Corbett.',6,5,1,'This itinerary is indicative and may change with weather and local conditions. Contact us to confirm inclusions and price.','assets/images/photos/nainital-lake.webp','published' FROM destinations WHERE slug='jim-corbett';
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,1,'Arrive in Nainital' FROM tours t WHERE slug='nainital-jim-corbett-tour' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=1);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,2,'Lake and local sightseeing' FROM tours t WHERE slug='nainital-jim-corbett-tour' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=2);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,3,'Bhimtal and surrounding lakes' FROM tours t WHERE slug='nainital-jim-corbett-tour' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=3);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,4,'Drive to Jim Corbett' FROM tours t WHERE slug='nainital-jim-corbett-tour' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=4);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,5,'Jungle safari' FROM tours t WHERE slug='nainital-jim-corbett-tour' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=5);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,6,'Departure' FROM tours t WHERE slug='nainital-jim-corbett-tour' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=6);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Naini Lake',1 FROM tours t WHERE slug='nainital-jim-corbett-tour' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=1);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Jungle safari',2 FROM tours t WHERE slug='nainital-jim-corbett-tour' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=2);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Hill and forest in one trip',3 FROM tours t WHERE slug='nainital-jim-corbett-tour' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=3);
INSERT IGNORE INTO tours (destination_id,category_id,title,slug,short_description,overview,duration_days,duration_nights,is_featured,important_info,cover_image,status) SELECT id,3,'Divine Uttarakhand Tour','divine-uttarakhand-tour','Ghats, temples, lakes and forests across Uttarakhand over eight days.','Ghats, temples, lakes and forests across Uttarakhand over eight days.',8,7,1,'This itinerary is indicative and may change with weather and local conditions. Contact us to confirm inclusions and price.','assets/images/photos/rishikesh-ganga.webp','published' FROM destinations WHERE slug='jim-corbett';
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,1,'Arrive in Haridwar, evening Ganga aarti' FROM tours t WHERE slug='divine-uttarakhand-tour' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=1);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,2,'Rishikesh bridges and ashrams' FROM tours t WHERE slug='divine-uttarakhand-tour' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=2);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,3,'Drive to Jim Corbett' FROM tours t WHERE slug='divine-uttarakhand-tour' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=3);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,4,'Jungle safari' FROM tours t WHERE slug='divine-uttarakhand-tour' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=4);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,5,'Drive to Nainital' FROM tours t WHERE slug='divine-uttarakhand-tour' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=5);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,6,'Naini Lake and temples' FROM tours t WHERE slug='divine-uttarakhand-tour' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=6);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,7,'Excursion to nearby lakes' FROM tours t WHERE slug='divine-uttarakhand-tour' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=7);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,8,'Departure' FROM tours t WHERE slug='divine-uttarakhand-tour' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=8);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Ganga aarti',1 FROM tours t WHERE slug='divine-uttarakhand-tour' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=1);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Rishikesh',2 FROM tours t WHERE slug='divine-uttarakhand-tour' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=2);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Corbett and Nainital',3 FROM tours t WHERE slug='divine-uttarakhand-tour' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=3);
INSERT IGNORE INTO tours (destination_id,category_id,title,slug,short_description,overview,duration_days,duration_nights,is_featured,important_info,cover_image,status) SELECT id,3,'Dubai Highlights Tour','dubai-highlights-tour','The classic Dubai sights: city tour, desert safari, Burj Khalifa area and the Marina.','The classic Dubai sights: city tour, desert safari, Burj Khalifa area and the Marina.',6,5,1,'This itinerary is indicative and may change with weather and local conditions. Contact us to confirm inclusions and price.','assets/images/photos/dubai-skyline-aerial.webp','published' FROM destinations WHERE slug='dubai';
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,1,'Arrive in Dubai' FROM tours t WHERE slug='dubai-highlights-tour' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=1);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,2,'City tour: old Dubai and the creek' FROM tours t WHERE slug='dubai-highlights-tour' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=2);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,3,'Desert safari' FROM tours t WHERE slug='dubai-highlights-tour' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=3);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,4,'Downtown Dubai and Burj Khalifa area' FROM tours t WHERE slug='dubai-highlights-tour' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=4);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,5,'Marina and Palm Jumeirah' FROM tours t WHERE slug='dubai-highlights-tour' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=5);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,6,'Departure' FROM tours t WHERE slug='dubai-highlights-tour' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=6);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Desert safari',1 FROM tours t WHERE slug='dubai-highlights-tour' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=1);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Downtown Dubai',2 FROM tours t WHERE slug='dubai-highlights-tour' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=2);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Dubai Marina',3 FROM tours t WHERE slug='dubai-highlights-tour' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=3);
INSERT IGNORE INTO tours (destination_id,category_id,title,slug,short_description,overview,duration_days,duration_nights,is_featured,important_info,cover_image,status) SELECT id,2,'Dubai & Muscat Adventure','dubai-muscat-adventure','Two Gulf cities in one trip: Dubai city and desert, then the mountains and sea front of Muscat.','Two Gulf cities in one trip: Dubai city and desert, then the mountains and sea front of Muscat.',8,7,1,'This itinerary is indicative and may change with weather and local conditions. Contact us to confirm inclusions and price.','assets/images/photos/muscat-corniche.webp','published' FROM destinations WHERE slug='dubai';
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,1,'Arrive in Dubai' FROM tours t WHERE slug='dubai-muscat-adventure' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=1);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,2,'Dubai city tour' FROM tours t WHERE slug='dubai-muscat-adventure' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=2);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,3,'Desert safari' FROM tours t WHERE slug='dubai-muscat-adventure' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=3);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,4,'Downtown and Marina' FROM tours t WHERE slug='dubai-muscat-adventure' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=4);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,5,'Travel to Muscat' FROM tours t WHERE slug='dubai-muscat-adventure' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=5);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,6,'Mutrah Corniche and souq' FROM tours t WHERE slug='dubai-muscat-adventure' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=6);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,7,'Muscat coast' FROM tours t WHERE slug='dubai-muscat-adventure' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=7);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,8,'Departure' FROM tours t WHERE slug='dubai-muscat-adventure' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=8);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Desert safari',1 FROM tours t WHERE slug='dubai-muscat-adventure' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=1);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Mutrah Corniche',2 FROM tours t WHERE slug='dubai-muscat-adventure' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=2);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Two countries, one trip',3 FROM tours t WHERE slug='dubai-muscat-adventure' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=3);
INSERT IGNORE INTO tours (destination_id,category_id,title,slug,short_description,overview,duration_days,duration_nights,is_featured,important_info,cover_image,status) SELECT id,5,'Dubai Luxury Honeymoon','dubai-luxury-honeymoon','Six days for couples with skyline evenings, a desert sunset and time by the sea.','Six days for couples with skyline evenings, a desert sunset and time by the sea.',6,5,1,'This itinerary is indicative and may change with weather and local conditions. Contact us to confirm inclusions and price.','assets/images/photos/dubai-burj-dusk.webp','published' FROM destinations WHERE slug='dubai';
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,1,'Arrive in Dubai' FROM tours t WHERE slug='dubai-luxury-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=1);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,2,'Downtown Dubai and fountain evening' FROM tours t WHERE slug='dubai-luxury-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=2);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,3,'Desert sunset experience' FROM tours t WHERE slug='dubai-luxury-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=3);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,4,'Palm Jumeirah and beach time' FROM tours t WHERE slug='dubai-luxury-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=4);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,5,'Marina evening' FROM tours t WHERE slug='dubai-luxury-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=5);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,6,'Departure' FROM tours t WHERE slug='dubai-luxury-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=6);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Burj Khalifa area',1 FROM tours t WHERE slug='dubai-luxury-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=1);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Desert sunset',2 FROM tours t WHERE slug='dubai-luxury-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=2);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Marina evening',3 FROM tours t WHERE slug='dubai-luxury-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=3);
INSERT IGNORE INTO tours (destination_id,category_id,title,slug,short_description,overview,duration_days,duration_nights,is_featured,important_info,cover_image,status) SELECT id,3,'Magical Bali: Ubud & Kuta','bali-ubud-kuta-holiday','Rice terraces and temples in Ubud, then beaches and sunsets around Kuta.','Rice terraces and temples in Ubud, then beaches and sunsets around Kuta.',7,6,1,'This itinerary is indicative and may change with weather and local conditions. Contact us to confirm inclusions and price.','assets/images/photos/ubud-rice-terraces.webp','published' FROM destinations WHERE slug='bali';
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,1,'Arrive and transfer to Ubud' FROM tours t WHERE slug='bali-ubud-kuta-holiday' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=1);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,2,'Rice terraces and Monkey Forest' FROM tours t WHERE slug='bali-ubud-kuta-holiday' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=2);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,3,'Temples and craft villages' FROM tours t WHERE slug='bali-ubud-kuta-holiday' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=3);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,4,'Transfer to Kuta' FROM tours t WHERE slug='bali-ubud-kuta-holiday' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=4);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,5,'Uluwatu temple and sunset' FROM tours t WHERE slug='bali-ubud-kuta-holiday' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=5);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,6,'Beach day' FROM tours t WHERE slug='bali-ubud-kuta-holiday' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=6);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,7,'Departure' FROM tours t WHERE slug='bali-ubud-kuta-holiday' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=7);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Tegallalang rice terraces',1 FROM tours t WHERE slug='bali-ubud-kuta-holiday' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=1);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Uluwatu Temple',2 FROM tours t WHERE slug='bali-ubud-kuta-holiday' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=2);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Kuta beach',3 FROM tours t WHERE slug='bali-ubud-kuta-holiday' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=3);
INSERT IGNORE INTO tours (destination_id,category_id,title,slug,short_description,overview,duration_days,duration_nights,is_featured,important_info,cover_image,status) SELECT id,4,'Bali Honeymoon','bali-honeymoon','A couples'' holiday in Bali with villa time, temple visits and coastal sunsets.','A couples'' holiday in Bali with villa time, temple visits and coastal sunsets.',6,5,1,'This itinerary is indicative and may change with weather and local conditions. Contact us to confirm inclusions and price.','assets/images/photos/villa-pool.webp','published' FROM destinations WHERE slug='bali';
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,1,'Arrive in Bali and settle in' FROM tours t WHERE slug='bali-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=1);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,2,'Ubud and rice terraces' FROM tours t WHERE slug='bali-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=2);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,3,'Leisure day' FROM tours t WHERE slug='bali-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=3);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,4,'Coast and Uluwatu sunset' FROM tours t WHERE slug='bali-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=4);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,5,'Beach day' FROM tours t WHERE slug='bali-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=5);
INSERT INTO tour_itineraries (tour_id,day_number,title) SELECT id,6,'Departure' FROM tours t WHERE slug='bali-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_itineraries x WHERE x.tour_id=t.id AND x.day_number=6);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Villa time',1 FROM tours t WHERE slug='bali-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=1);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Ubud',2 FROM tours t WHERE slug='bali-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=2);
INSERT INTO tour_highlights (tour_id,text,sort_order) SELECT id,'Uluwatu sunset',3 FROM tours t WHERE slug='bali-honeymoon' AND NOT EXISTS (SELECT 1 FROM tour_highlights x WHERE x.tour_id=t.id AND x.sort_order=3);
