<?php

declare(strict_types=1);


global $master_matr_arr, $similar_mat_arr, $relation_mat_arr;


$similar_mat_arr = array();
$relation_mat_arr = array();

$mat_names = array_keys($master_matr_arr);
$mat_count = count($mat_names);
// print_rdie($mat_names);

$sims = array();

for ($i = 0; $i < $mat_count; $i++) {
  $imat_name = $mat_names[$i];
  $imat_data = $master_matr_arr[$imat_name];
  $imat_data['amust'] = (int) $imat_data['amust'];
  if ($imat_data['amust'] > 0) continue; //skip amust

  $imat_protein = (float) $imat_data['protein'];
  $imat_karbo = (float) $imat_data['karbo'];
  $ibig_protein = $imat_protein > $imat_karbo;
  $ibig_karbo = $imat_protein < $imat_karbo;
  $idel_karbo_protein = abs($imat_protein - $imat_karbo);

  for ($j = $i + 1; $j < $mat_count; $j++) {
    $jmat_name = $mat_names[$j];
    $jmat_data = $master_matr_arr[$jmat_name];
    $jmat_data['amust'] = (int) $jmat_data['amust'];
    if ($jmat_data['amust'] > 0) continue; //skip amust

    $jmat_protein = (float) $jmat_data['protein'];
    $jmat_karbo = (float) $jmat_data['karbo'];
    $jbig_protein = $jmat_protein > $jmat_karbo;
    $jbig_karbo = $jmat_protein < $jmat_karbo;
    $jdel_karbo_protein = abs($jmat_protein - $jmat_karbo);

    $del_protein = (float) abs($imat_protein - $jmat_protein);
    $div_protein = (float) max(max($imat_protein, $jmat_protein), 0.001);
    $pro_protein = (float) $del_protein / $div_protein * 100;
    $sim_protein = ($pro_protein < SIMILAR_PERCENT_PROTEIN) || ($del_protein < SIMILAR_ABSOLUT);

    $del_karbo = (float) abs($imat_karbo - $jmat_karbo);
    $div_karbo = (float) max(max($imat_karbo, $jmat_karbo), 0.001);
    $pro_karbo = (float) $del_karbo / $div_karbo * 100;
    $sim_karbo = ($pro_karbo < SIMILAR_PERCENT_KARBO) || ($del_karbo < SIMILAR_ABSOLUT);

    // not similar, if both are generally balanced between karbo-protein
    $bor = $idel_karbo_protein < SIMILAR_KARBO_PROTEIN || $jdel_karbo_protein < SIMILAR_KARBO_PROTEIN;
    $band = $idel_karbo_protein < SIMILAR_KARBO_PROTEIN && $jdel_karbo_protein < SIMILAR_KARBO_PROTEIN;
    if ($bor && !$band) continue;

    $is_ij_dual_nut = $band;
    $is_ij_protein = $ibig_protein && $jbig_protein;
    $is_ij_karbo = $ibig_karbo && $jbig_karbo;
    $is_ij_similar = $sim_protein && $sim_karbo;
    $is_similar = $is_ij_dual_nut || $is_ij_similar || ($is_ij_protein || $is_ij_karbo);

    // $is_similar = ($sim_protein && $sim_karbo) && (($ibig_protein && $jbig_protein) || ($ibig_karbo && $jbig_karbo));

    $key_name1 = $imat_name . '---' . $jmat_name;
    $key_name2 = $jmat_name . '---' . $imat_name;

    $similar_mat_arr[$key_name1] = $is_similar;
    $similar_mat_arr[$key_name2] = $is_similar;

    $sims[$key_name1] = array($key_name1, $del_protein, $pro_protein, $sim_protein, $del_karbo, $pro_karbo, $sim_karbo, $is_similar);
    // print_rdie($sims[$key_name1]);

    // push to $relation_mat_arr
    if ($is_similar) {
      if (!isset($relation_mat_arr[$imat_name])) $relation_mat_arr[$imat_name] = array();
      if (!isset($relation_mat_arr[$jmat_name])) $relation_mat_arr[$jmat_name] = array();
      $relation_mat_arr[$imat_name][] = $jmat_name;
      $relation_mat_arr[$jmat_name][] = $imat_name;
    }
  }

  // print_rdie(array($similar_mat_arr));
}

// print_rdie(array($similar_mat_arr));
// print_rdie(array($sims));
// print_rdie(array($relation_mat_arr));
