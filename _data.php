<?php

declare(strict_types=1);


$ori_master_matr_arr = array(
	'cp112' => array( // grower, finisher, pakan jadi
		14000, // harga
		38,    // protein
		33.5,  // karbo
		3,     // lemak
		6.5,   // serat
		0,     // lain-lain
		1,     // is_amust
		25,    // max percent (1-100)
		1,     // min percent (1-100), must > 0
		2900,  // kilo kalori per kg
	),
	'crum592' => array( // grower, finisher
		14000, // harga
		16,    // protein
		0,     // karbo
		3,     // lemak
		7,     // serat
		0,     // lain-lain
		1,     // is_amust
		25,    // max percent (1-100)
		1,     // min percent (1-100), must > 0
		3300,  // kilo kalori per kg
	),
	'crum591' => array( // starter
		14000, // harga
		22,    // protein
		0,     // karbo
		5,     // lemak
		5,     // serat
		0,     // lain-lain
		1,     // is_amust
		25,    // max percent (1-100)
		1,     // min percent (1-100), must > 0
		3150,  // kilo kalori per kg
	),


	'jagung' => array(
		8000,  // harga, 8000
		8,     // protein
		70,    // karbo
		5.5,   // lemak
		2.5,   // serat
		0,     // lain-lain
		0,     // amust
		0,     // max percent (1-100)
		0,     // min percent (1-100)
		3550,  // kilo kalori per kg
	),
	'bekatul' => array(
		7000,  // harga, 7000
		11,    // protein
		48,    // karbo
		15,    // lemak
		22,    // serat
		0,     // lain-lain
		0,     // amust
		0,     // max percent (1-100)
		0,     // min percent (1-100)
		3100,  // kilo kalori per kg
	),
	'dedak' => array(
		2500,  // harga, 2500
		8,     // protein
		42,    // karbo
		12,    // lemak
		13,    // serat
		0,     // lain-lain
		0,     // amust
		0,     // max percent (1-100)
		0,     // min percent (1-100)
		2200,  // kilo kalori per kg
	),


	// udanawu, blitar. pohong selep: 2600/kg
	'tgaplek' => array(
		6500, // harga, 8000
		1,    // protein
		82,   // karbo
		1,    // lemak
		5,    // serat
		0,    // lain-lain
		0,    // amust
		0,    // max percent (1-100)
		0,    // min percent (1-100)
		3500, // kilo kalori per kg
	),
	'tonggok' => array( // onggok kering
		4800,  // harga, 5000
		2,     // protein
		78,    // karbo, 63-81
		1,     // lemak
		15,    // serat, 10-35
		0,     // lain-lain
		0,     // amust
		0,     // max percent (1-100)
		0,     // min percent (1-100)
		3250,  // kilo kalori per kg, 2780-3140
	),
	'tkedelai' => array(
		7000, // harga
		36,   // protein
		30,   // karbo
		20,   // lemak
		6,    // serat
		0,    // lain-lain
		0,    // amust
		0,    // max percent (1-100)
		0,    // min percent (1-100)
		3800, // kilo kalori per kg
	),
	// 'tampkedelai' => array(
	// 	11000,
	// 	25,
	// 	38,
	// 	18,
	// 	5,
	// 	0
	// ),



	// 'tkachijau' => array(
	// 	5500, // was= 5000
	// 	23,
	// 	46,
	// 	1.3,
	// 	16,
	// 	0
	// ),
	// 'tkupkachijau' => array(
	// 	5000, // was= 5000
	// 	11,
	// 	55,
	// 	1.5,
	// 	18,
	// 	0
	// ),


	// desa jati, udanawu, blitar
	// 'troti' => array(
	//   4500, // harga
	//   12,   // protein
	//   74,   // karbo
	//   3.5,  // lemak
	//   4.25, // serat
	//   0,    // lain-lain
	//   0,    // amust
	//   0,    // max percent (1-100)
	//   0,    // min percent (1-100)
	//   4000, // kilo kalori per kg
	// ),
	// 'tmie' => array(
	//   7500, // harga
	//   10.5, // protein
	//   64,   // karbo
	//   13.5, // lemak
	//   1.4,  // serat
	//   0,    // lain-lain
	//   0,    // amust
	//   0,    // max percent (1-100)
	//   0,    // min percent (1-100)
	//   4150, // kilo kalori per kg
	// ),
	// 'kulit_kedelai' => array(
	//   5500, // harga
	//   18,   // protein
	//   45,   // karbo
	//   5,    // lemak
	//   22,   // serat
	//   0,    // lain-lain
	//   0,    // amust
	//   0,    // max percent (1-100)
	//   0,    // min percent (1-100)
	//   2100, // kilo kalori per kg
	// ),
	'tcgf' => array(
		3900, // harga, 3850
		18,   // protein
		54,   // karbo
		3,    // lemak
		9.5,  // serat
		0,    // lain-lain
		0,    // amust
		25,   // max percent (1-100)
		0,    // min percent (1-100)
		2100, // kilo kalori per kg
	),



	// tunge, kediri
	'tikan27' => array(
		7500,  // harga, 7500
		27,    // protein, 45
		3,     // karbo
		10,    // lemak
		2,     // serat
		0,     // lain-lain
		0,     // amust
		10,    // max percent (1-100)
		0,     // min percent (1-100)
		3400,  // kilo kalori per kg
	),
	'trajukerang' => array(
		4500,  // harga, 4500
		35,    // protein
		7.5,   // karbo
		2,     // lemak
		15,    // serat
		0,     // lain-lain
		0,     // amust
		9,     // max percent (1-100)
		0,     // min percent (1-100)
		1800,  // kilo kalori per kg
	),
	'tkangkung' => array(
		3000,  // harga
		20,    // protein
		41,    // karbo
		3.25,  // lemak
		16.5,  // serat
		0,     // lain-lain
		0,     // amust
		9,     // max percent (1-100)
		0,     // min percent (1-100)
		2000,  // kilo kalori per kg
	),
	'tbsawit' => array(
		3000,  // harga
		15,    // protein
		50,    // karbo
		9,     // lemak
		17,    // serat
		0,     // lain-lain
		0,     // amust
		9,     // max percent (1-100)
		0,     // min percent (1-100)
		3200,  // kilo kalori per kg
	),


	// kepung, kediri
	// 'susureject' => array(
	// 	5000, // harga
	// 	45,   // protein
	// 	40,   // karbo
	// 	1,    // lemak
	// 	2,    // serat
	// 	0,    // lain-lain
	// 	0,    // amust
	// 	15,   // max percent (1-100)
	// 	0,    // min percent (1-100)
	// 	4400, // kilo kalori per kg
	// ),

	// bahan mamel
	'gamblong' => array(
		1500,  // harga
		2,     // protein
		78,    // karbo
		1,     // lemak
		5,     // serat
		0,     // lain-lain
		0,     // amust
		0,     // max percent (1-100)
		0,     // min percent (1-100)
		3200,  // kilo kalori per kg
	),


	// wates, kediri
	'ampkelapa' => array(
		4000,  // harga
		7,     // protein
		48,    // karbo
		18,    // lemak
		14,    // serat
		0,     // lain-lain
		0,     // amust
		0,     // max percent (1-100)
		0,     // min percent (1-100)
		2700,  // kilo kalori per kg
	),
	'karak' => array(
		5000,  // harga, 5500
		7,     // protein
		77,    // karbo
		1.5,   // lemak
		1,     // serat
		0,     // lain-lain
		0,     // amust
		0,     // max percent (1-100)
		0,     // min percent (1-100)
		3650,  // kilo kalori per kg
	),

	// 'ampastahu_kering' => array(
	//   3800, // harga
	//   23,   // protein
	//   35,   // karbo
	//   6,    // lemak
	//   15,   // serat
	//   0,    // lain-lain
	//   0,    // amust
	//   0,    // max percent (1-100)
	//   0,    // min percent (1-100)
	//   3200, // kilo kalori per kg
	// ),
	// 'bungkil_kopra' => array(
	//   3500, // harga
	//   21,   // protein
	//   47,   // karbo
	//   8,    // lemak
	//   14,   // serat
	//   0,    // lain-lain
	//   0,    // amust
	//   0,    // max percent (1-100)
	//   0,    // min percent (1-100)
	//   2800, // kilo kalori per kg
	// ),


	// 'jagkatul_kunjang' => array(
	//   3500, // harga
	//   10.5, // protein
	//   55.0, // karbo
	//   3.0,  // lemak
	//   14.0, // serat
	//   0,    // lain-lain
	//   0,    // is_amust
	//   10,   // max percent (1-100)
	//   0,    // min percent (1-100)
	//   2900, // kilo kalori per kg
	// ),




	// joho wates, WA 087810161211
	'kebi' => array(
		5500, // harga
		11,   // protein
		62,   // karbo
		15,   // lemak
		7,    // serat
		0,    // lain-lain
		0,    // amust
		0,    // max percent (1-100)
		0,    // min percent (1-100)
		2850, // kilo kalori per kg
	),

	// kediri kota, WA 085757450494
	'tbkopra' => array(
		3700, // harga
		18,   // protein
		52,   // karbo
		12,   // lemak
		9,    // serat
		0,    // lain-lain
		0,    // amust
		20,   // max percent (1-100)
		0,    // min percent (1-100)
		3050, // kilo kalori per kg
	),

	'tampkedelai' => array(
		3500, // harga
		22,   // protein
		25,   // karbo
		18,   // lemak
		16,   // serat
		0,    // lain-lain
		0,    // amust
		15,   // max percent (1-100) (batasi ketat karena kadar garam tinggi)
		0,    // min percent (1-100)
		2925, // kilo kalori per kg
	),

	// kediri kota, GOR jayabaya,
	'sbmsapuan' => array(
		7500, // harga
		44,   // protein
		31,   // karbo
		2,    // lemak
		6,    // serat
		0,    // lain-lain
		0,    // amust
		15,   // max percent (1-100)
		0,    // min percent (1-100)
		3400, // kilo kalori per kg
	),

	// Jl. jendral S Parman waru sidoarjo jawa timur. WA 085746722242
	'mbmlokal' => array(
		7500,  // harga
		30,    // protein
		2,     // karbo
		12,    // lemak
		3,     // serat
		0,     // lain-lain
		0,     // amust
		10,    // max percent (1-100)
		0,     // min percent (1-100)
		2450,  // kilo kalori per kg
	),


	/*
	'pollard' => array(
		9000, // harga
		15,   // protein
		58,   // karbo
		6,    // lemak
		10,   // serat
		0,    // lain-lain
		0,    // amust
		35,   // max percent (1-100)
		0,    // min percent (1-100)
		2600, // kilo kalori per kg
	),
	//*/


	// situbondo, pasuruan, banyuwangi
	'tikan60' => array(
		6500,  // harga, 7500
		60,    // protein
		3,     // karbo
		10,    // lemak
		2,     // serat
		0,     // lain-lain
		0,     // amust
		10,    // max percent (1-100)
		0,     // min percent (1-100)
		3400,  // kilo kalori per kg
	),
	'tikan50' => array(
		6000,  // harga, 7500
		50,    // protein
		3,     // karbo
		10,    // lemak
		2,     // serat
		0,     // lain-lain
		0,     // amust
		10,    // max percent (1-100)
		0,     // min percent (1-100)
		3400,  // kilo kalori per kg
	),


	// https://www.facebook.com/groups/nutrisiternakmedion/posts/1458278676415200/
	// https://www.facebook.com/groups/nutrisiternakmedion/posts/1455135810062820/
	'tkanola' => array(
		8700,   // harga 8000=raw, 700=jasa nepung
		37,     // protein
		34,     // karbo
		2.5,    // lemak
		10,     // serat
		0,      // lain-lain
		0,      // amust
		0,      // max percent (1-100)
		0,      // min percent (1-100)
		1856,   // kilo kalori per kg (ME)
	),

	// bkk, sbm, bungkil kedelai.
	'sbmbkk' => array(
		10000, // harga perkiraan
		46,    // protein
		30,    // karbo
		2,     // lemak
		7,     // serat
		0,     // lain-lain
		0,     // amust
		0,     // max percent (1-100)
		0,     // min percent (1-100)
		2350,  // kilo kalori per kg
	),


	'ddgs' => array(
		6300, // harga
		28,   // protein
		41.5, // karbo
		10,   // lemak
		9.5,  // serat
		5,    // lain-lain
		0,    // amust
		30,   // max percent (1-100)
		0,    // min percent (1-100)
		2800, // kilo kalori per kg
	),
);


// prepare master matr
$master_matr_arr = array();
$maxperc_arr = array();
$minperc_arr = array();

foreach ($ori_master_matr_arr as $nama_bahan => $aa) {
	if (count($aa) < 10) print_rdie(array('bad material', $aa));
	// print_rdie($aa);

	$a['harga'] = $aa[0];
	$a['protein'] = $aa[1];
	$a['karbo'] = $aa[2];
	$a['lemak'] = $aa[3];
	$a['serat'] = $aa[4];
	// $a['lain']= $aa[5];

	$a['lain'] = 100 - ($aa[1] + $aa[2] + $aa[3] + $aa[4]);
	if ($a['lain'] < 0) print_rdie(array($nama_bahan, $a));

	$a['amust'] = (int) $aa[6];
	$a['maxperc'] = (float) $aa[7];
	$a['minperc'] = (float) $aa[8];
	$a['kkalkg'] = (float) $aa[9];

	$master_matr_arr[$nama_bahan] = $a;

	if ($a['maxperc'] > 0) $maxperc_arr[$nama_bahan] = $a['maxperc'];
	if ($a['minperc'] > 0) $minperc_arr[$nama_bahan] = $a['minperc'];
}

// print_rdie($master_matr_arr);
// print_rdie(array('max' => $maxperc_arr, 'min' => $minperc_arr));
// print_rdie(array_keys($master_matr_arr));
