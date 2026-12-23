<?php
/**
 * Client-supplied default content.
 * Source: Haramain_Youth_Development_Programme.docx,
 * Historical_sites_in_Al-Makkah.pdf and Historical_sites_in_Al-Madinah.pdf
 * supplied 23 Dec 2026. Dates and prices were NOT supplied, so they are
 * deliberately left as "to be confirmed" — never invent them.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function hr_default_sites() {
	return array(
		'makkah' => array(
			'label' => 'Makkah Al-Mukarramah',
			'intro' => 'Historical sites in Makkah, the first holiest city, and surrounding areas.',
			'sites' => array(
				'Masjid al-Haram', 'Al-Kaaba', 'Zamzam Well',
				'Safa and Marwah (Sa\'i)', 'Hira Cave, Mount of Light (Jabal al-Noor) — site of the first Qur\'anic revelation',
				'Ghar Thawr — cave where Prophet Muhammad ﷺ and Abu Bakr took shelter during the Hijrah',
				'Al-Mu\'alla Cemetery — historic burial ground linked to early Muslims and the Prophet\'s family, including Khadijah',
				'Tuwa Well, Jarwal', 'Mount Arafat', 'Masjid Namirah', 'Muzdalifah', 'Mina camps',
				'Holy Qur\'an Museum', 'Exhibition of the Two Holy Mosques Architecture',
				'International Museum of the Prophet\'s Biography & Clock Tower Museum',
				'Masjid al-Jinn', 'Masjid al-Ijabah', 'Masjid al-Hijrah', 'Masjid al-Rayah',
				'Masjid al-Bay\'ah — commemorating the Pledges of al-Aqabah',
				'Masjid al-Khayf, Mina', 'Masjid al-Mash\'ar al-Haram, Muzdalifah',
				'Masjid Aishah — miqat for Umrah from Makkah', 'Masjid al-Ju\'ranah',
				'Al-Hudaybiyyah Mosque', 'Taif (day excursion area)', 'Souk Okaz, Taif',
				'Jeddah — gateway for pilgrims by air and sea',
			),
		),
		'madinah' => array(
			'label' => 'Al-Madinah Al-Munawwarah',
			'intro' => 'Historical sites in Madinah, the second holiest city, and surrounding areas.',
			'sites' => array(
				'Al-Masjid an-Nabawi (the Prophet\'s Mosque)', 'Al-Rawdah al-Sharifah',
				'Window of Abu Bakr', 'Bi\'r Haa\' Well', 'Jannat al-Baqi Cemetery',
				'Quba Mosque — the first mosque in Islam', 'Well of the Ring',
				'The Shaded Orchard / Well of Adhq Farm', 'Al-Miqat — Abyar Ali',
				'Palace of Urwah ibn al-Zubayr', 'Al-Jumu\'ah Mosque — where the first Friday prayer took place',
				'Al-Qiblatain Mosque — where the qibla was redirected to Makkah',
				'Seven Mosques: Masjid Aishah', 'Seven Mosques: Al-Fath Mosque',
				'Seven Mosques: Salman al-Farsi Mosque', 'Seven Mosques: Abu Bakr al-Siddiq Mosque',
				'Seven Mosques: Umar ibn al-Khattab Mosque', 'Seven Mosques: Ali ibn Abi Talib Mosque',
				'Seven Mosques: Fatimah az-Zahra Mosque', 'Al-Ghamamah Mosque',
				'Mount Uhud', 'Martyrs of Uhud', 'Hamra al-Asad',
				'Mount Ayr', 'Hejaz Railway Museum', 'Dar Al Madinah Museum',
				'King Fahd Glorious Qur\'an Printing Complex', 'Wadi al-Aqiq al-Mubarak',
				'Wadi al-Jinn', 'Old Market of Madinah (Souk al-Manakha)', 'Madinah Dates Market',
				'Market of Al-Halaqa', 'Saqifah Bani Sa\'idah — where Abu Bakr was elected first Khalifa',
				'Al-Aliyah Mall', 'Rashid Mall', 'Al-Noor Mall',
				'Badr — site of the first battle in Islam and martyrs\' cemetery',
				'Yanbu — port city', 'Mada\'in Saleh / Al-Ula',
			),
		),
	);
}

function hr_default_faqs() {
	return array(
		array( 'Who is the programme for?', 'UK Muslim students aged 12–15.' ),
		array( 'How long is the programme?', '10 days in total — 3 days in Makkah and 7 days in Madinah.' ),
		array( 'What is the SECE framework?', 'Spiritual, Educational, Cultural and Entertainment & Enrichment. The balance is Spiritual 35%, Educational 30%, Cultural 20% and Entertainment & Enrichment 15%.' ),
		array( 'What is the overall objective?', 'More than performing Umrah or visiting historical sites: to help young British Muslims return home with a stronger sense of faith, identity, confidence, independence and social responsibility.' ),
		array( 'How are students kept safe?', 'Safeguarding, supervised movement, adequate rest, hydration, parental consent and age-appropriate learning are incorporated throughout all four SECE categories. Full safeguarding details should be published here once approved by the client.' ),
		array( 'What are the dates and price?', 'Dates and fees are to be confirmed by Haramain Retreats. Register your interest on the Contact / Apply page and the team will share them as soon as they are released.' ),
		array( 'What is included in the fee?', 'To be confirmed by the client. Do not publish inclusions (flights, visa, insurance, transfers, meals or accommodation) until they are confirmed in writing.' ),
	);
}
