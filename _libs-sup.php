<?php

declare(strict_types=1);


global $master_supl_arr, $def_mix_cap, $suplemen_price_per_kg_mix, $suplemen_price_per_mix;
global $suplemen_gram_tot, $sup_hpp_per_gram, $sup_hpp_noongkir_per_kg;



function sup_klas_A_old()
{
  global $master_supl_arr, $def_mix_cap, $suplemen_price_per_kg_mix, $suplemen_price_per_mix;
  global $suplemen_gram_tot, $sup_hpp_per_gram, $sup_hpp_noongkir_per_kg;

  $pakan_tot_kg_per_day = 200; // kg
  $pakan_tot_gram_per_day = $pakan_tot_kg_per_day * 1000; // gram

  $sup_percent = 2;
  $sup_tot_kg_per_day = $sup_percent / 100 * $pakan_tot_kg_per_day;
  $sup_tot_gram_per_day = $sup_tot_kg_per_day * 1000;
  $mulby_per_day = $sup_tot_gram_per_day / $suplemen_gram_tot;

  $period_days = 7;

  print_rr(array(
    'total suplemen per day (gram)' => $sup_tot_gram_per_day,
    'total suplemen weight per def mix (gram)' => $suplemen_gram_tot,
    'multiply porsi' => $mulby_per_day,
  ));

  $sum_bporsi = 0;
  $sum_porsi_for_days = 0;
  $sum_sup_sub_total = 0;
  foreach ($master_supl_arr as $nama_bahan => $adata) {
    $asup_harga = $adata['harga']; // harga per kemasan
    $asup_pack = $adata['pack']; // gram kemasan
    $asup_porsi = $adata['porsi']; // gram porsi per 100 kg pakan
    $asup_ongkir = $adata['ongkir']; // ongkir

    $bporsi = $asup_porsi * $mulby_per_day;
    $sum_bporsi += $bporsi;

    $porsi_for_days = ceil($bporsi * $period_days);
    $adata['porsi_for_days'] = $porsi_for_days;
    $sum_porsi_for_days += $porsi_for_days;

    // compute how many packs for days
    $packs_for_days = ceil($porsi_for_days / $asup_pack);
    $packs_price_for_days = $packs_for_days * $asup_harga;
    $adata['packs_for_days'] = $packs_for_days;
    $adata['packs_price_for_days'] = $packs_price_for_days;

    // compute ongkir for packs for days
    $ongkir_for_days = $packs_for_days * $asup_ongkir;
    $adata['ongkir_for_days'] = $ongkir_for_days;

    if ($ongkir_for_days > $packs_price_for_days) print_rdie("FATAL ERROR: $nama_bahan, ongkir > harga");

    // sub total
    $asup_sub_total = $packs_price_for_days + $ongkir_for_days;
    $adata['asup_sub_total'] = $asup_sub_total;
    $sum_sup_sub_total += $asup_sub_total;

    // push
    $master_supl_arr[$nama_bahan] = $adata;

    // print_rdie($adata);
  }

  $sup_hpp_all_per_kg = $sum_sup_sub_total / ($sum_porsi_for_days / 1000);

  print_rr(array(
    $master_supl_arr,
    'sum_bporsi' => $sum_bporsi,
    'delta' => $sum_bporsi - $sup_tot_gram_per_day,
    'sum_porsi_for_days (gram)' => $sum_porsi_for_days,
    'sum_porsi_for_days (kg)' => $sum_porsi_for_days / 1000 . "\n\n",

    //--
    'suplemen_price_per_kg_mix' => $suplemen_price_per_kg_mix,
    'sum_price_per_mix' => $suplemen_price_per_mix,
    'def_mix_cap' => $def_mix_cap,
    'sup_gram_tot' => $suplemen_gram_tot,
    'sup_hpp_per_gram' => $sup_hpp_per_gram,
    'sup_hpp_per_kg (no ongkir)' => $sup_hpp_noongkir_per_kg . "\n\n",

    //--
    'total suplemen per day (gram)' => $sup_tot_gram_per_day,
    'total suplemen weight per def mix (gram)' => $suplemen_gram_tot,
    'multiply porsi' => $mulby_per_day . "\n\n",

    //-- sum
    'sum_sup_sub_total' => $sum_sup_sub_total,
    'sup_hpp_all_per_kg' => $sup_hpp_all_per_kg,
    'period_days' => $period_days,
  ));
}


/**
 * $dest_weight_sup_kg float target weight suplement in KG
 * return float $hpp_sup_per_kg
 */
function sup_compute(float $dest_weight_sup_kg, array $skip_mats = array()): float
{
  global $master_supl_arr;

  // create local copy of master_supl_arr
  $local_supl_arr = $master_supl_arr;
  foreach ($skip_mats as $anama_bahan) {
    unset($local_supl_arr[$anama_bahan]);
  }

  // re-compute suplement percent
  $suplemen_gram_tot = 0;
  foreach ($local_supl_arr as $nama_bahan => $adata) {
    $suplemen_gram_tot += $adata['porsi'];
  }
  foreach ($local_supl_arr as $nama_bahan => $adata) {
    $local_supl_arr[$nama_bahan]['percent'] = $adata['porsi'] / $suplemen_gram_tot * 100;
  }


  // compute tot weight per bahan for $weight_sup
  $weight_sups_tot = 0;
  $price_sups_tot = 0;
  foreach ($local_supl_arr as $nama_bahan => $adata) {
    // print_rdie($adata);
    if (in_array($nama_bahan, $skip_mats)) continue;

    $aweight = $adata['percent'] / 100 * $dest_weight_sup_kg * 1000;

    // for debugging
    $weight_sups_tot += $aweight;

    // compute kemasan
    $apack_num = ceil($aweight / $adata['pack']);

    // compute harga + ongkir, utk semua kemasan
    $aprice = $apack_num * ($adata['harga'] + $adata['ongkir']);
    $price_sups_tot += $aprice;
    // print_rdie(array($adata, $nama_bahan, $aweight, $apack_num, $aprice));

    $local_supl_arr[$nama_bahan]['act_weight'] = $aweight;
    $local_supl_arr[$nama_bahan]['act_pack_num'] = $apack_num;
    $local_supl_arr[$nama_bahan]['act_price'] = $aprice;
  }
  // print_rdie(array($dest_weight_sup_kg, $weight_sups_tot));


  // compute hpp suplemen per kg
  $hpp_sup_per_kg = $price_sups_tot / ($weight_sups_tot / 1000);
  $hpp_sup_per_kg = ceil($hpp_sup_per_kg);
  // print_rdie(array($dest_weight_sup_kg, $weight_sups_tot, $hpp_sup_per_kg));

  $rets = array(
    'datas' => $local_supl_arr,
    'hpp_sup_per_kg' => $hpp_sup_per_kg,
  );

  return $hpp_sup_per_kg;
}


function sup_print(float $dest_weight_sup_kg)
{
  $skip_sups_A = array('bkopra', 'bsawit', 'vanilla_flavor', 'arang_bubuk');
  $skip_sups_B = array('vanilla_flavor', 'bawang_putih', 'arang_bubuk');
  $super_A = sup_compute($dest_weight_sup_kg, $skip_sups_A);
  $super_B = sup_compute($dest_weight_sup_kg, $skip_sups_B);

  echo "\n\n --- Minimum order: $dest_weight_sup_kg KG \n";
  printf("Super A: %s /kg \n", number_format($super_A, 0, ',', '.'));
  printf("Super B: %s /kg \n", number_format($super_B, 0, ',', '.'));
}
