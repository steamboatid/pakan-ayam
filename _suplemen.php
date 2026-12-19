<?php

declare(strict_types=1);


global $master_supl_arr, $def_mix_cap, $suplemen_price_per_kg_mix, $suplemen_price_per_mix;
global $suplemen_gram_tot, $sup_hpp_per_gram, $sup_hpp_noongkir_per_kg;
global $master_filler_arr;

// vitamin, mineral, asam amino, enzym
// herbal, antioksidan

// topmix (medion)	150
// prozyme (medion)	50
// belazyme / natuzyme	50
// herbal growth promoter	100
//
// bawang putih bubuk	50
// arang bubuk	50
// tepung rajungan+kerang	900
// tepung kangkung	150


// https://shopee.co.id/premixternak

$ori_master_supl_arr = array(
  'topmix_medion' => array(
    23000, //harga, per kemasan
    500, //gram, kemasan
    300, //porsi, per 100kg pakan
    0, //ongkir, lokal wonorejo rungkut

    250, // min porsi GA, per 100kg pakan
    350, // max porsi GA, per 100kg pakan
    1, // amust
  ),
  'mineral_feed_supplement' => array(
    12000, //harga, per kemasan
    1000, //gram, kemasan
    1000, //porsi, per 100kg pakan
    0, //ongkir, lokal wonorejo rungkut

    1000, // min porsi GA, per 100kg pakan
    2000, // max porsi GA, per 100kg pakan
    1, // amust
  ),
  'prozyme_medion' => array(
    68000, //harga, per kemasan
    1000, //gram, kemasan
    100, //porsi, per 100kg pakan
    0, //ongkir, lokal wonorejo rungkut

    90, // min porsi GA, per 100kg pakan
    110, // max porsi GA, per 100kg pakan
    1, // amust
  ),
  // 'belazyme_natuzyme' => array(
  //   75000, //harga, per kemasan
  //   1000, //gram, kemasan
  //   75, //porsi, per 100kg pakan
  //   0, //ongkir, lokal wonorejo rungkut

  //   50, // min porsi GA, per 100kg pakan
  //   100, // max porsi GA, per 100kg pakan
  //   1, // amust
  // ),

  'herbal_growth_promoter' => array(
    21000, //harga, per kemasan, 30000=babi, 21000=ayam
    1000, //gram, kemasan
    320, //porsi, per 100kg pakan
    0, //ongkir, lokal wonorejo rungkut

    100, // min porsi GA, per 100kg pakan
    1500, // max porsi GA, per 100kg pakan
    1, // amust
  ),

  // https://shopee.co.id/TEPUNG-TEMULAWAK-SUPER-1-KG-UNGGAS-JAYA-Suplemen-Herbal-Penambah-Nafsu-Makan-Ayam-Sapi-Bebek-Babi-i.916049108.20689702989?extraParams=%7B%22display_model_id%22%3A194361432310%2C%22model_selection_logic%22%3A3%7D&image_ids=sg-11134201-825a3-mu77294cruo770
  'temulawak' => array(
    24500, //harga, per kemasan
    1000, //gram, kemasan
    100, //porsi, per 100kg pakan
    0, //ongkir, lokal wonorejo rungkut

    100, // min porsi GA, per 100kg pakan
    1500, // max porsi GA, per 100kg pakan
    0, // amust
  ),

  // https://shopee.co.id/Bawang-Putih-Bubuk-1-Kg-Yutakachi-Premium-Garlic-Powder-Rempah-Murni-Alami-i.229451377.5217551718?extraParams=%7B%22display_model_id%22%3A72516053505%2C%22model_selection_logic%22%3A3%7D&image_ids=0aad40bbf2ddbfefc646f4e54fb8217b
  // https://shopee.co.id/GARLIC-POWDER-1KG-RUINOM-Feed-Additive-Allicin-25-Herbal-Grow-Promotor-Ternak-Sapi-Unggas-Babi-Ikan-i.658310126.22128660460?extraParams=%7B%22display_model_id%22%3A221113947044%2C%22model_selection_logic%22%3A3%7D&image_ids=id-11134207-81zte-mtncv9ng9q0xc7
  'bawang_putih' => array(
    60000, //harga, per kemasan
    1000, //gram, kemasan
    10, //porsi, per 100kg pakan
    0, //ongkir, lokal wonorejo rungkut, was 3500

    0, // min porsi GA, per 100kg pakan
    20, // max porsi GA, per 100kg pakan
    0, // amust
  ),

  // https://shopee.co.id/Activated-Charcoal-Powder-Serbuk-Bubuk-Arang-Teeth-Whitening-500gr-i.18805866.4231375752?extraParams=%7B%22display_model_id%22%3A70150460509%2C%22model_selection_logic%22%3A3%7D&image_ids=f9159c2e0fc6da875bb746730d7af7ff
  'arang_bubuk' => array(
    20000, //harga, per kemasan
    500, //gram, kemasan
    50, //porsi, per 100kg pakan
    3500, //ongkir, shopee

    0, // min porsi GA, per 100kg pakan
    75, // max porsi GA, per 100kg pakan
    0, // amust
  ),


  // lokasi: perak, surabaya
  // 'debu_sbm' => array(
  //   4000, //harga, per kemasan
  //   1000, //gram, kemasan
  //   200, //porsi, per 100kg pakan
  //   0, //ongkir, lokal surabaya, perak
  // ),
  // 'ddgs' => array(
  //   4000, //harga, per kemasan
  //   1000, //gram, kemasan
  //   200, //porsi, per 100kg pakan
  //   0, //ongkir, lokal surabaya, perak
  // ),
  // 'cgf' => array(
  //   4000, //harga, per kemasan
  //   1000, //gram, kemasan
  //   200, //porsi, per 100kg pakan
  //   0, //ongkir, lokal surabaya, perak
  // ),
  // 'cgc' => array(
  //   4000, //harga, per kemasan
  //   1000, //gram, kemasan
  //   200, //porsi, per 100kg pakan
  //   0, //ongkir, lokal surabaya, perak
  // ),

  // lokasi: tropodo II, sidoarjo
  'bkopra' => array(
    4500, //harga, per kemasan
    1000, //gram, kemasan
    500, //porsi, per 100kg pakan
    0, //ongkir, lokal surabaya, perak

    0, // min porsi GA, per 100kg pakan
    500, // max porsi GA, per 100kg pakan
    0, // amust
  ),
  'bsawit' => array(
    4000, //harga, per kemasan
    1000, //gram, kemasan
    500, //porsi, per 100kg pakan
    0, //ongkir, lokal surabaya, perak

    0, // min porsi GA, per 100kg pakan
    500, // max porsi GA, per 100kg pakan
    0, // amust
  ),


  // lokasi: tunge
  // 'tepung_rajungan_kerang' => array(
  //   4500, //harga, per kemasan
  //   1000, //gram, kemasan
  //   100, //porsi, per 100kg pakan
  //   0, //ongkir, lokal tunge
  // ),
  // 'tbsawit' => array(
  //   3000, //harga, per kemasan
  //   1000, //gram, kemasan
  //   300, //porsi, per 100kg pakan
  //   0, //ongkir, lokal tunge
  // ),
  // 'kangkung' => array(
  //   3000, //harga, per kemasan
  //   1000, //gram, kemasan
  //   300, //porsi, per 100kg pakan
  //   0, //ongkir, lokal tunge
  // ),



  /*
  // lokasi: kalidawir, tulungagung
  // https://www.facebook.com/groups/222739350186010/?multi_permalinks=930496879410250&hoisted_section_header_type=recently_seen
  'ampas_kangkung' => array(
    3500, //harga, per kemasan
    1000, //gram, kemasan
    100, //porsi, per 100kg pakan
    0, //ongkir, jne/jnt 8000
  ),
  'ampas_jagung_tawar' => array(
    1700, //harga, per kemasan
    1000, //gram, kemasan
    300, //porsi, per 100kg pakan
    0, //ongkir, jne/jnt 8000
  ),
  'ampas_kedele_kering' => array(
    2400, //harga, per kemasan
    1000, //gram, kemasan
    200, //porsi, per 100kg pakan
    0, //ongkir, jne/jnt 8000
  ),
  //*/


  /*
  // https://www.facebook.com/groups/222739350186010/posts/1034186122374658/
  'bio_growth_feed' => array(
    2800, //harga, per kemasan
    1000, //gram, kemasan
    870, //porsi, per 100kg pakan
    8000, //ongkir, jne/jnt
  ),//*/


  // ----- MIKRO NUTRIEN -----

  /*
  // // https://shopee.co.id/Bawang-Bombay-bubuk-1kg-onion-powder-i.1252790348.29614349331?extraParams=%7B%22display_model_id%22%3A251797192088%2C%22model_selection_logic%22%3A3%7D&image_ids=sg-11134201-824i4-mpephd02dlhr79
  // 'bawang_bombay' => array(
  //   70000, //harga, per kemasan
  //   1000, //gram, kemasan
  //   100, //porsi, per 100kg pakan
  // ),

  // // https://shopee.co.id/Tepung-Brokoli-(1Kg)-brokoli-tepung-sayur-free-gluten-mpasi-mpasi-organik-brokoli-i.256470090.8387661725?extraParams=%7B%22display_model_id%22%3A152148505876%2C%22model_selection_logic%22%3A3%7D&image_ids=7ac3ba7835facfa272e3b44ee6c155f8
  // 'brokoli' => array(
  //   300000, //harga, per kemasan, mahal
  //   1000, //gram, kemasan
  //   100, //porsi, per 100kg pakan
  // ),

  // https://shopee.co.id/Bubuk-Daun-Kelor-Murni-500gr-1kg-Daun-Kelor-Bubuk-Moringa-Powder-i.163906141.6715429619?extraParams=%7B%22display_model_id%22%3A262891291882%2C%22model_selection_logic%22%3A3%7D&image_ids=id-11134207-7rbk6-m9rjul3hubdp2e
  'kelor' => array(
    60000, //harga, per kemasan
    1000, //gram, kemasan
    200, //porsi, per 100kg pakan
  ),

  // https://shopee.co.id/Ketumbar-Bubuk-Original-500gr-Aroma-Harum-i.207732101.22276096133?extraParams=%7B%22display_model_id%22%3A194489000831%2C%22model_selection_logic%22%3A3%7D&image_ids=sg-11134201-8257z-mrkhxt3ze3gn07
  'ketumbar' => array(
    25000, //harga, per kemasan
    500, //gram, kemasan
    75, //porsi, per 100kg pakan
  ),
  // 'oregano' => array(
  //   0, //harga, per kemasan, mahal
  //   1000, //gram, kemasan
  //   100, //porsi, per 100kg pakan
  // ),

  // https://shopee.co.id/Bubuk-Daun-Jinten-1-Kg-Powder-Food-Grade-Pure-Organik-Asli-Bumi-Indonesia-i.1633745824.49004629950?extraParams=%7B%22display_model_id%22%3A370429967366%2C%22model_selection_logic%22%3A3%7D&image_ids=sg-11134201-8262m-mjg1f0zfyb5v03
  'jinten' => array(
    25000, //harga, per kemasan
    1000, //gram, kemasan
    75, //porsi, per 100kg pakan
  ),

  // https://shopee.co.id/TEPUNG-KACANG-HIJAU-MURNI-1KG-i.312187112.16796584388?extraParams=%7B%22display_model_id%22%3A222208849638%2C%22model_selection_logic%22%3A3%7D&image_ids=id-11134207-7r98q-lnh9soifg7b5c1
  'kacang_ijo' => array(
    15000, //harga, per kemasan
    1000, //gram, kemasan
    100, //porsi, per 100kg pakan
  ),
  //*/
);


$master_filler_arr = array(
  'bkopra',
  'bsawit',
);



unset($ori_master_supl_arr['kelor']);
unset($ori_master_supl_arr['ketumbar']);
unset($ori_master_supl_arr['jinten']);
unset($ori_master_supl_arr['kacang_ijo']);
// unset($ori_master_supl_arr['temulawak']);
// unset($ori_master_supl_arr['arang_bubuk']);
// unset($ori_master_supl_arr['bawang_putih']);
// unset($ori_master_supl_arr['vanilla_flavor']);
// unset($ori_master_supl_arr['kangkung']);

// print_rdie($master_supl_arr);

$master_supl_arr = array();
$suplemen_price_per_mix = 0;
$suplemen_gram_tot = 0;

foreach ($ori_master_supl_arr as $nama_bahan => $aa) {
  if (!isset($aa[6])) print_rdie("FATAL ERROR: $nama_bahan");

  $a = array();
  $a['name'] = (string) $nama_bahan;
  $a['harga'] = (float) $aa[0]; // harga per kemasan
  $a['pack'] = (float) $aa[1]; // gram kemasan
  $a['porsi'] = (float) $aa[2]; // gram porsi per 100 kg pakan
  $a['ongkir'] = (float) $aa[3]; // ongkir per kg to surabaya

  // for GA
  $amin = min((float) $aa[4], (float) $aa[5]);
  $amax = max((float) $aa[4], (float) $aa[5]);
  $a['min_porsi'] = $amin; // gram min porsi
  $a['max_porsi'] = $amax; // gram max porsi

  // allow zero for NOT amust
  $a['amust'] = (bool) $aa[6];
  if (!$a['amust']) $a['min_porsi'] = 0; // gram min porsi

  $price_per_gram = round($a['harga'] / $a['pack'], 1);
  $price_per_mix = round($price_per_gram * $a['porsi'], 1);
  $a['price_per_mix'] = (float) $price_per_mix;

  $master_supl_arr[$nama_bahan] = $a;
  $suplemen_price_per_mix += $a['price_per_mix'];

  $suplemen_gram_tot += $a['porsi'];
  echo "$nama_bahan: \t" . $a['porsi'] . " gram \n";
  // print_rdie($a);
}

// compute percent
foreach ($master_supl_arr as $nama_bahan => $bb) {
  $master_supl_arr[$nama_bahan]['percent'] = $bb['porsi'] / $suplemen_gram_tot * 100;
}
// print_rdie(array($master_supl_arr, $suplemen_gram_tot));


$suplemen_price_per_kg_mix = ceil($suplemen_price_per_mix / $def_mix_cap);
$sup_hpp_per_gram = ($suplemen_price_per_mix / $suplemen_gram_tot);
$sup_hpp_noongkir_per_kg = $sup_hpp_per_gram * 1000;


/*
print_rdie(
  array(
    'suplemen_price_per_kg_mix' => $suplemen_price_per_kg_mix,
    'sum_price_per_mix' => $suplemen_price_per_mix,
    'def_mix_cap' => $def_mix_cap,
    'sup_gram_tot' => $suplemen_gram_tot,
    'sup_hpp_per_gram' => $sup_hpp_per_gram,
    'sup_hpp_noongkir_per_kg' => $sup_hpp_noongkir_per_kg,
  )
);
//*/
