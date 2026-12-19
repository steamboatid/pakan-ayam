<?php

declare(strict_types=1);



function sup_get_set_amust_master(string $amat_name = 'bkopra')
{
  global $master_supl_arr;

  if (!isset($master_supl_arr[$amat_name])) print_rdie("FATAL ERROR: $amat_name");

  $master_supl_arr[$amat_name]['amust'] = 1;
  $master_supl_arr[$amat_name]['min_porsi'] = 1;
}

function sup_get_unset_amust_master(string $amat_name = 'bkopra')
{
  global $master_supl_arr;

  if (!isset($master_supl_arr[$amat_name])) print_rdie("FATAL ERROR: $amat_name");

  $master_supl_arr[$amat_name]['amust'] = 0;
  $master_supl_arr[$amat_name]['min_porsi'] = 0;
}

function sup_ga_update_agent_mat_percent(array &$aagent)
{
  $sum_porsi = 0;
  foreach ($aagent['mats'] as $amat_name => $adata) {
    // print_rdie($adata);
    $sum_porsi += $adata['porsi'];
  }
  foreach ($aagent['mats'] as $amat_name => $adata) {
    $aagent['mats'][$amat_name]['percent'] = $adata['porsi'] / $sum_porsi * 100;
  }
}

function sup_ga_compute_hpp(array &$aagent, float $dest_weight_sup_kg): float
{
  global $master_supl_arr;

  $weight_sups_tot = 0;
  $price_sups_tot = 0;
  foreach ($aagent['mats'] as $amat_name => $adata) {
    // print_rdie($adata);
    $sup_data = $master_supl_arr[$amat_name];
    $aweight = $adata['percent'] / 100 * $dest_weight_sup_kg * 1000;
    $weight_sups_tot += $aweight;

    // compute kemasan
    $apack_num = ceil($aweight / $sup_data['pack']);

    // compute harga + ongkir, utk semua kemasan
    $aprice = $apack_num * ($sup_data['harga'] + $sup_data['ongkir']);
    $price_sups_tot += $aprice;

    $aagent['mats'][$amat_name]['act_weight'] = $aweight;
    $aagent['mats'][$amat_name]['act_pack_num'] = $apack_num;
    $aagent['mats'][$amat_name]['act_price'] = $aprice;
    // print_rdie($aagent['mats'][$amat_name]);
  }
  // print_rdie(array($dest_weight_sup_kg, $weight_sups_tot));

  $hpp_sup_per_kg = $price_sups_tot / ($weight_sups_tot / 1000);
  $hpp_sup_per_kg = ceil($hpp_sup_per_kg);
  // print_rdie($hpp_sup_per_kg);

  return $hpp_sup_per_kg;
}

function sup_ga_compute_agent_fitness(array &$aagent)
{
  global $master_supl_arr, $master_filler_arr;

  // compute percent
  sup_ga_update_agent_mat_percent($aagent);

  // compute hpp
  $hpp_10 = sup_ga_compute_hpp($aagent, 10);
  $hpp_30 = sup_ga_compute_hpp($aagent, 30);
  $hpp_50 = sup_ga_compute_hpp($aagent, 50);
  $hpp_100 = sup_ga_compute_hpp($aagent, 100);
  $hpp_all = $hpp_10 + $hpp_30 + $hpp_50 + $hpp_100;

  // compute total porsi NOT amust
  $tot_filler_price = 0;
  $tot_non_amust_price = 0;
  $tot_non_amust_num = 0;
  foreach ($aagent['mats'] as $amat_name => $adata) {
    // print_rdie($adata);
    $sup_data = $master_supl_arr[$amat_name];
    // print_rdie($sup_data);

    $is_amust = (bool) $sup_data['amust'];
    if ($is_amust) continue;

    $tot_non_amust_price += $adata['act_price'];
    $tot_non_amust_num++;

    if (in_array($amat_name, $master_filler_arr)) {
      $tot_filler_price += $adata['act_price'];
    }
  }

  // compute fitness
  // $afitness = ($hpp_all + $tot_non_amust_price) / 1000;
  $afitness = $hpp_all / (1 + $tot_filler_price);
  $afitness = round($afitness, 3);
  // print_rdie($afitness);


  $aagent['fitness'] = $afitness;
  $aagent['fit_done'] = true;

  $aagent['hpp_10'] = $hpp_10;
  $aagent['hpp_30'] = $hpp_30;
  $aagent['hpp_50'] = $hpp_50;
  $aagent['hpp_100'] = $hpp_100;
  $aagent['hpp_all'] = $hpp_all;
  $aagent['tot_non_amust_price'] = $tot_non_amust_price;
  $aagent['tot_non_amust_num'] = $tot_non_amust_num;
  $aagent['tot_filler_price'] = $tot_filler_price;

  if (is_zero($afitness)) print_rdie($aagent);
}

function sup_ga_update_agent_non_zero_ops(array &$ag, string $ops): int
{
  $non_zero = 0;
  foreach ($ag['mats'] as $amat_name => $adata) {
    if (!is_zero($adata['porsi'])) $non_zero++;
    // print_rdie($adata);
  }

  $ag['non_zero'] = $non_zero;
  $ag['ops'] = $ops;

  return $non_zero;
}

function sup_ga_init_agent(array $aref = array(), float $min_porsi = 1.0): array
{
  global $master_supl_arr;

  $aref_ops = isset($aref['ops']) ? $aref['ops'] : 'init';

  $aagent = array(
    'mats' => array(),
    'non_zero' => 0,
    'fitness' => PHP_INT_MAX,
    'fit_done' => false,
  );

  $matr_arr_idx = array_keys($master_supl_arr);

  // init material porsis
  $aagent_mats = array();
  foreach ($matr_arr_idx as $amat_name) {
    $aagent_mats[$amat_name]['amust'] = (bool) $master_supl_arr[$amat_name]['amust'];
    $aagent_mats[$amat_name]['porsi'] = 0.0;
  }


  // init porsi|bagian
  array_shuffle($matr_arr_idx);
  // print_rdie($matr_arr_idx);
  // print_rdie($master_supl_arr);

  foreach ($matr_arr_idx as $amat_name) {
    $amat_data = $master_supl_arr[$amat_name];
    // print_rdie($amat_data);

    $is_amust = (bool) $amat_data['amust'];
    $amin_porsi = (float) $amat_data['min_porsi'];
    $amax_porsi = (float) $amat_data['max_porsi'];
    $aporsi = random_float($amin_porsi, $amax_porsi);
    $aporsi = (int) round($aporsi, 0);
    // $aporsi = (!$is_amust && rand(0, 10) < 5) ? 0 : $aporsi; // allow zero for no amust
    $aporsi = !$is_amust ? 0 : $aporsi; // allow zero for no amust
    $aagent_mats[$amat_name]['porsi'] = $aporsi;
  }

  $aagent = array(
    'mats' => $aagent_mats,
    'fitness' => PHP_INT_MAX,
    'fit_done' => false,
  );

  sup_ga_update_agent_non_zero_ops($aagent, 'init');
  // print_rdie($aagent);

  return $aagent;
}


function sup_ga_dist_mat_porsi(array $aga, array $agb): float
{
  global $master_supl_arr;

  // $dbg = array();
  $mat_names = array_keys($master_supl_arr);
  $mat_porsi_dists = array();
  foreach ($mat_names as $amat_name) {
    $mat_porsi_a = (float) $aga['mats'][$amat_name]['porsi'];
    $mat_porsi_b = (float) $agb['mats'][$amat_name]['porsi'];
    $mat_porsi_dists[] = abs($mat_porsi_a - $mat_porsi_b);
  }
  // print_rdie($mat_porsi_dists);

  $dist_mat = calculate_rms($mat_porsi_dists);
  // if ($dist_mat < 0.1) print_rdie(array($mat_porsi_dists, $dist_mat));

  return $dist_mat;
}

function sup_ga_is_good_agent_to_agent(array $aga, array $agb): bool
{
  $is_good = true;

  // check material distance
  if ($is_good) {
    $dist_mat = sup_ga_dist_mat_porsi($aga, $agb);
    $is_good = $dist_mat > MIN_DIST_MAT_PORSI;
  }

  if ($is_good) {
    $ba = $aga['fit_done'] ?? false;
    $bb = $agb['fit_done'] ?? false;

    // check fitness
    if ($ba && $bb) {
      $del_fitness = (float) abs($aga['fitness'] - $agb['fitness']);
      $max_fitness = (float) max($aga['fitness'], $agb['fitness']);
      $max_fitness = is_zero($max_fitness) ? 1 : $max_fitness;
      $pro_fitness = round($del_fitness / $max_fitness * 100);
      $is_good = $pro_fitness > MIN_DIST_FITNESS;
      // if (!$is_good) print_rdie(array($aga, $agb, $pro_fitness));
    }
  }

  return $is_good;
}

function sup_ga_is_good_agent_to_population(array &$main_pop, array $aagent): bool
{
  $is_good = true; // if main_pop is empty, then it's good
  foreach ($main_pop as $pop_agent) {
    $is_good = sup_ga_is_good_agent_to_agent($pop_agent, $aagent);
    if (!$is_good) break;
  }
  return $is_good;
}



function sup_ga_init_pop(int $num = 100): array
{
  $agent_arr = array();
  $nears = 0;
  // $fails = 0;

  for ($i = 0; $i < $num; $i++) {

    $aagent = sup_ga_init_agent();
    sup_ga_compute_agent_fitness($aagent);
    // print_rdie($aagent);

    // make sure distance is OK, not too close to other agents
    if (count($agent_arr) > 0 && $nears < $num) {
      $is_good = sup_ga_is_good_agent_to_population($agent_arr, $aagent);
      if (!$is_good) {
        echo ".";
        $i--;
        $nears++;
        continue;
      }
    }

    $agent_arr[] = $aagent;
    // print_rdie($aagent);
  }

  return $agent_arr;
}







function sup_ga_fixing_agent_mats(array &$ag, array $aref)
{
  global $master_supl_arr;

  foreach ($ag['mats'] as $amat_name => $adata) {
    // print_rdie($adata);

    $ag['mats'][$amat_name]['amust'] = (bool) $master_supl_arr[$amat_name]['amust'];

    // rounding porsi
    $ag['mats'][$amat_name]['porsi'] = round($adata['porsi']);
    if ($ag['mats'][$amat_name]['porsi'] < TOO_SMALL_GRAM_SUPL)
      $ag['mats'][$amat_name]['porsi'] = 0;

    // check within ranges, then revert $aref
    if (
      $ag['mats'][$amat_name]['porsi'] > $master_supl_arr[$amat_name]['max_porsi'] ||
      $ag['mats'][$amat_name]['porsi'] < $master_supl_arr[$amat_name]['min_porsi']
    ) {
      $ag['mats'][$amat_name]['porsi'] = $aref['mats'][$amat_name]['porsi'];
    }

    // check within ranges, then revert to ranges
    if ($ag['mats'][$amat_name]['porsi'] > $master_supl_arr[$amat_name]['max_porsi'])
      $ag['mats'][$amat_name]['porsi'] = $master_supl_arr[$amat_name]['max_porsi'];
    if ($ag['mats'][$amat_name]['porsi'] < $master_supl_arr[$amat_name]['min_porsi'])
      $ag['mats'][$amat_name]['porsi'] = $master_supl_arr[$amat_name]['min_porsi'];


    if ($adata['porsi'] > 0) {
      continue;
    }

    $is_amust = $master_supl_arr[$amat_name]['amust'];
    // print_rdie($is_amust);

    // if amust and zero, then revert to $aref
    if ($is_amust && is_zero($ag['mats'][$amat_name]['porsi']))
      $ag['mats'][$amat_name]['porsi'] = $aref['mats'][$amat_name]['porsi'];

    // if still zero
    if ($is_amust && is_zero($ag['mats'][$amat_name]['porsi'])) {
      $amin = $master_supl_arr[$amat_name]['min_porsi'];
      $amax = $master_supl_arr[$amat_name]['max_porsi'];
      $ag['mats'][$amat_name]['porsi'] = (int) round(random_float($amin, $amax), 0);
    }

    // last
    if ($ag['mats'][$amat_name]['porsi'] < TOO_SMALL_GRAM_SUPL)
      $ag['mats'][$amat_name]['porsi'] = 0;
  }
}


/**
 * return array population
 */
function sup_ga_doing_crossover(array $aga, array $agb): array
{
  global $master_supl_arr;

  $ag1 = $aga; // blx alpha
  // $ag2 = $aga; // middle
  // $ag3 = $aga; // add: A+B
  // $ag4 = $aga; // max
  // $ag5 = $aga; // min
  // $ag6 = $aga; // geo mean
  $ag7 = $aga; // 1 value of any parent
  // print_rdie($ag1);

  $matr_arr_idx = array_keys($master_supl_arr);
  // array_shuffle($matr_arr_idx);
  // print_rdie($matr_arr_idx);

  // compute porsi|bagian
  $alpha = 0.05; // 5%
  $amust_min = 0.9;
  foreach ($matr_arr_idx as $mat_name) {
    // print_rdie($aga['mats'][$mat_name]);

    // blx alpha
    $vala = $aga['mats'][$mat_name]['porsi'];
    $valb = $agb['mats'][$mat_name]['porsi'];
    $amax = round(max($vala, $valb), 1);
    $amin = round(min($vala, $valb), 1);
    $adel = abs($amax - $amin);
    $bmin = max(0.1, $amin - ($alpha * $adel));
    $bmax = $amax + ($alpha * $adel);
    $bmin = min($bmin, $bmax);
    $bmax = max($bmin, $bmax);
    $ag1['mats'][$mat_name]['porsi'] = !is_zero($adel) ? random_float($bmin, $bmax) : random_float(0.1, 2) * $vala;

    // // middle
    // $ag2['mats'][$mat_name]['porsi'] = ($amin + $amax) / 2;

    // // add
    // $ag3['mats'][$mat_name]['porsi'] = $amin + $amax;

    // // max
    // $ag4['mats'][$mat_name]['porsi'] = $amax;

    // // min
    // $ag5['mats'][$mat_name]['porsi'] = $amin;

    // // geo mean
    // $ag6['mats'][$mat_name]['porsi'] = is_zero($bmin) && is_zero($bmax) ? 0 : max(0.1, sqrt($bmin * $bmax));

    // 1 value of any parent
    $ag7['mats'][$mat_name]['porsi'] = random_integer(1, 10) <= 5 ? $vala : $valb;
  }
  // print_rdie($ag4);

  sup_ga_fixing_agent_mats($ag1, $aga);
  // sup_ga_fixing_agent_mats($ag2, $aga);
  // sup_ga_fixing_agent_mats($ag3, $aga);
  // sup_ga_fixing_agent_mats($ag4, $aga);
  // sup_ga_fixing_agent_mats($ag5, $aga);
  // sup_ga_fixing_agent_mats($ag6, $aga);
  sup_ga_fixing_agent_mats($ag7, $aga);

  $the_pop = array();
  if (sup_ga_update_agent_non_zero_ops($ag1, "crossover: 1")) $the_pop[] = $ag1;
  // if (sup_ga_update_agent_non_zero_ops($ag2, "crossover: 2")) $the_pop[] = $ag2;
  // if (sup_ga_update_agent_non_zero_ops($ag3, "crossover: 3")) $the_pop[] = $ag3;
  // if (sup_ga_update_agent_non_zero_ops($ag4, "crossover: 4")) $the_pop[] = $ag4;
  // if (sup_ga_update_agent_non_zero_ops($ag5, "crossover: 5")) $the_pop[] = $ag5;

  // if (sup_ga_update_agent_non_zero_ops($ag6, "crossover: 6")) $the_pop[] = $ag6;
  if (sup_ga_update_agent_non_zero_ops($ag7, "crossover: 7")) $the_pop[] = $ag7;

  return $the_pop;
}

function sup_ga_crossover(array $apop): array
{
  $num = count($apop);
  if ($num < 3) print_rdie('FATAL ERROR');


  $the_pop = array();
  for ($i = 0; $i < $num - 1; $i++) {
    $aga = $apop[$i];
    for ($j = $i + 1; $j < $num; $j++) {
      $agb = $apop[$j];

      // ga_doing_crossover returning population = array of agents
      $cr_pop = sup_ga_doing_crossover($aga, $agb);
      $the_pop = array_merge($the_pop, $cr_pop);
    }
  }

  return $the_pop;
}



/**
 * Aggregate Mate Pool Mutation
 */
function sup_ga_mutate_by_pop_ampm(array $apop, string $mut_kind): array
{
  global $master_supl_arr;

  $num = count($apop);
  if ($num < 2) return array();

  $matr_arr_idx = array_keys($master_supl_arr);

  $ag_low = $apop[0]; // lower range
  $ag_upp = $apop[0]; // upper range
  $ag_mid = $apop[0]; // middle range
  $ag_rag = $apop[0]; // full range
  // $ag_sum = $apop[0];

  $alpha = 0.05; // 5%

  foreach ($matr_arr_idx as $amat_name) {

    // get porsi from all agents in the pop
    $ag_porsis = array();
    foreach ($apop as $aag) {
      $ag_porsis[] = $aag['mats'][$amat_name]['porsi'];
    }

    $asum = array_sum($ag_porsis);
    // $ag_sum['mats'][$amat_name]['porsi'] = $asum;


    $amin = min($ag_porsis);
    $amax = max($ag_porsis);
    $adel = abs($amax - $amin);
    $ddel = $alpha * $adel;
    $amid = ($amax + $amin) / 2;

    // full range
    $btop = max(0.1, $amin - $ddel);
    $bbot = $amax + $ddel;
    $ag_rag['mats'][$amat_name]['porsi'] = random_float($btop, $bbot);

    // mid
    $mmin = max(0.1, $amid - $ddel);
    $mmax = max(0.1, $amid + $ddel);
    $ag_mid['mats'][$amat_name]['porsi'] = random_float($mmin, $mmax);

    // low
    $lmin = max(0.1, $amin - $ddel);
    $lmax = max(0.1, $amin + $ddel);
    $ag_low['mats'][$amat_name]['porsi'] = random_float($lmin, $lmax);

    // upp
    $umin = max(0.1, $amax - $ddel);
    $umax = max(0.1, $amax + $ddel);
    $ag_upp['mats'][$amat_name]['porsi'] = random_float($umin, $umax);
  }

  // fixng mats
  // sup_ga_fixing_agent_mats($ag_sum, $apop[0]);
  sup_ga_fixing_agent_mats($ag_low, $apop[0]);
  sup_ga_fixing_agent_mats($ag_upp, $apop[0]);
  sup_ga_fixing_agent_mats($ag_mid, $apop[0]);
  sup_ga_fixing_agent_mats($ag_rag, $apop[0]);

  $rets = array();
  // if (sup_ga_update_agent_non_zero_ops($ag_sum, "mutate: ampm sum $mut_kind")) $rets[] = $ag_sum;
  if (sup_ga_update_agent_non_zero_ops($ag_low, "mutate: ampm lower $mut_kind")) $rets[] = $ag_low;
  if (sup_ga_update_agent_non_zero_ops($ag_upp, "mutate: ampm upper $mut_kind")) $rets[] = $ag_upp;
  if (sup_ga_update_agent_non_zero_ops($ag_mid, "mutate: ampm middle $mut_kind")) $rets[] = $ag_mid;
  if (sup_ga_update_agent_non_zero_ops($ag_rag, "mutate: ampm full range $mut_kind")) $rets[] = $ag_rag;


  return $rets;
}

function sup_ga_mutate_max_filler(array $aref): array|bool
{
  global $master_supl_arr, $master_filler_arr;

  $agf = $aref;
  foreach ($master_filler_arr as $amat_name) {
    if (is_array($agf['mats'][$amat_name])) {
      // print_rdie($agf['mats'][$amat_name]);
      if (!$agf['mats'][$amat_name]['amust']) continue;
      $agf['mats'][$amat_name]['porsi'] = $master_supl_arr[$amat_name]['max_porsi'];
    }
  }
  sup_ga_fixing_agent_mats($agf, $aref);

  if (sup_ga_update_agent_non_zero_ops($agf, "mutate: max filler")) return $agf;
  else return false;
}

function sup_ga_mutate_max_herbal(array $aref): array|bool
{
  global $master_supl_arr;

  // $porsi_hgp = $aref['mats']['herbal_growth_promoter']['porsi'];
  // $porsi_tml = $aref['mats']['temulawak']['porsi'];

  // // skip if already big
  // if ($porsi_tml >= $porsi_hgp) return false;

  $max_hgp = $master_supl_arr['herbal_growth_promoter']['max_porsi'];
  $max_tml = $master_supl_arr['herbal_growth_promoter']['max_porsi'];
  $max_porsi = max($max_hgp, $max_tml);

  $agf = $aref;
  $agf['mats']['herbal_growth_promoter']['porsi'] = $max_porsi;
  $agf['mats']['temulawak']['porsi'] = $max_porsi;
  sup_ga_fixing_agent_mats($agf, $aref);
  // print_rdie($agf['mats']);

  if (sup_ga_update_agent_non_zero_ops($agf, "mutate: max herbal")) return $agf;
  else return false;
}

function sup_ga_mutation(array $apop, string $mut_kind): array
{
  global $master_supl_arr, $master_filler_arr;

  $num = count($apop);
  if ($num < 1) return array();

  $matr_arr_idx = array_keys($master_supl_arr);
  $the_pop = array();
  $amust_min = 0.9;

  for ($i = 0; $i < $num; $i++) {
    $aga = $apop[$i];

    $ag1 = $aga; // add/reduce random, +/- 5%
    $ag2 = $aga; // multiply by 0.01, 2.1
    // $ag2 = $aga; // multiply by 0.01, 0.999
    // $ag3 = $aga; // multiply by 1.01-2.1
    // $ag4 = $aga; // unzero
    // $ag5 = $aga; // zero one material

    $done1 = 0;
    $done2 = 0;
    $done3 = 0;
    $done4 = 0;
    $done5 = 0;

    array_shuffle($matr_arr_idx);
    foreach ($matr_arr_idx as $mat_name) {

      $done_all = $done1 + $done2 + $done3 + $done4 + $done5;
      // if ($done_all > 0) break;

      // add/reduce random porsi
      if ($done_all < 1 && !is_zero($ag1['mats'][$mat_name]['porsi'])) {
        $aporsi = (float) $ag1['mats'][$mat_name]['porsi'];
        $add_perc = random_float(-5, 5); // may plus or negative, percent
        $add_porsi = $add_perc / 100 * $aporsi;
        if (abs($add_perc) > 0) {
          $ag1['mats'][$mat_name]['porsi'] = max($aporsi + $add_porsi, 0);
          $done1++;
        }
      }

      // multiply porsi by 0.01, 2.1
      if ($done_all < 1 && !is_zero($ag2['mats'][$mat_name]['porsi'])) {
        $small_porsi = random_float(0.01, 2.1);
        $ag2['mats'][$mat_name]['porsi'] = max($ag2['mats'][$mat_name]['porsi'] * $small_porsi, 0);
        $done2++;
      }

      // // multiply by factor: 1.01-2.1
      // if ($done_all < 1 && !is_zero($ag3['mats'][$mat_name]['porsi'])) {
      //   $mul_porsi = random_float(1.01, 2.1);
      //   $ag3['mats'][$mat_name]['porsi'] *= $mul_porsi;
      //   $done3++;
      // }

      // // unzero empty porsi
      // if ($done_all < 1 && is_zero($ag4['mats'][$mat_name]['porsi'])) {
      //   $not_zero_porsi = random_float(0, 3);
      //   if ($not_zero_porsi > 0) {
      //     $ag4['mats'][$mat_name]['porsi'] = $not_zero_porsi;
      //     $done4++;
      //   }
      // }

      // // zero one material
      // if ($done_all < 1 && !is_zero($ag5['mats'][$mat_name]['porsi'])) {
      //   $ag5['mats'][$mat_name]['porsi'] = 0.0;
      //   $done5++;
      // }

    } // foreach mat
    // print_rdie(array($done1, $done2, $done3, $done4, $done5));


    sup_ga_fixing_agent_mats($ag1, $aga);
    sup_ga_fixing_agent_mats($ag2, $aga);
    // sup_ga_fixing_agent_mats($ag3, $aga);
    // sup_ga_fixing_agent_mats($ag4, $aga);
    // sup_ga_fixing_agent_mats($ag5, $aga);

    // compute non_zero
    if (sup_ga_update_agent_non_zero_ops($ag1, "mutate: 1 $mut_kind")) $the_pop[] = $ag1;
    if (sup_ga_update_agent_non_zero_ops($ag2, "mutate: 2 $mut_kind")) $the_pop[] = $ag2;
    // if (sup_ga_update_agent_non_zero_ops($ag3, "mutate: 3 $mut_kind")) $the_pop[] = $ag3;
    // if (sup_ga_update_agent_non_zero_ops($ag4, "mutate: 4 $mut_kind")) $the_pop[] = $ag4;
    // if (sup_ga_update_agent_non_zero_ops($ag5, "mutate: 5 $mut_kind")) $the_pop[] = $ag5;
    //*/
  }

  // mutate by pop, ampm: min, max, mid, range, sum
  $ampm_pop = sup_ga_mutate_by_pop_ampm($apop, $mut_kind);
  $the_pop = array_merge($the_pop, $ampm_pop);


  // maximize filler, $master_filler_arr
  $fil_pop = array();
  $her_pop = array();
  $mut_pop = array_merge($the_pop, array($aga));

  foreach ($mut_pop as $amut_agent) {
    $agf = sup_ga_mutate_max_filler($amut_agent);
    if (is_array($agf)) $fil_pop[] = $agf;

    $agh = sup_ga_mutate_max_herbal($amut_agent);
    if (is_array($agh)) $her_pop[] = $agh;
  }
  $the_pop = array_merge($the_pop, $fil_pop, $her_pop);

  return $the_pop;
}




function sup_ga_is_agent_better(array $ag1, array $ag2): bool
{
  $is_better = false;
  $b1 = $ag1['fitness'] < $ag2['fitness'];
  // $b2 = $ag1['price_per_kg'] < $ag2['price_per_kg'];
  // $b3 = empty($ag1['str_mul']) && !empty($ag2['str_mul']);
  // $is_better = $b1 || ($b2 && $b3);
  // $is_better = $b1 || $b2;
  $is_better = $b1;
  return $is_better;
}


function sup_ga_select(array $apop): array
{
  if (count($apop) < 5) print_rdie('FATAL ERROR');

  // init and auto append worst agent
  $agent_worst = array_pop($apop);
  $bpop = array($agent_worst);

  array_shuffle($apop);
  $ag1 = array_pop($apop);
  $ag2 = array_pop($apop);
  $aga = sup_ga_is_agent_better($ag1, $ag2) ? $ag1 : $ag2;
  $bpop[] = $aga;

  array_shuffle($apop);
  $ag1 = array_pop($apop);
  $ag2 = array_pop($apop);
  $agb = sup_ga_is_agent_better($ag1, $ag2) ? $ag1 : $ag2;
  $bpop[] = $agb;

  return $bpop;
}


// ascending sort
function sup_ga_sort_population(array &$apop)
{
  usort($apop, static function (array $agent_a, array $agent_b): int {
    return $agent_a['fitness'] <=> $agent_b['fitness'];
  });
}


function sup_ga_compute_population(array &$apop)
{
  foreach ($apop as $idx => $aagent) {
    sup_ga_compute_agent_fitness($aagent);
    $apop[$idx] = $aagent;
    // print_rdie($aagent);
  }
}



function sup_ga_get_good_agents(array &$main_pop, array &$res_pop): array
{
  global $pop_num;

  // sort first
  sup_ga_sort_population($main_pop);

  // worst agent
  $last_idx = array_key_last($main_pop);
  $agent_worst = $main_pop[$last_idx];
  $worst_fitness = (float) $agent_worst['fitness'];
  $worst_price = (float) $agent_worst['hpp_all'];

  $good_num = 0;
  $good_pop = array();
  foreach ($res_pop as $idx => $aagent) {
    $aagent_fitness = (float) $aagent['fitness'];
    $aagent_price = (float) $aagent['hpp_all'];
    // print_rdie($aagent);

    // force more on cheap agents
    $b1 = $aagent_fitness < $worst_fitness;
    $b2 = $aagent_price < $worst_price;
    // $bb = $b1 || $b2;
    $bb = $b1;

    if (
      $bb &&
      sup_ga_is_good_agent_to_population($main_pop, $aagent)
    ) {
      $good_pop[] = $aagent;
      $good_num++;
    }
    //--
    else {
      unset($aagent);
      unset($res_pop[$idx]);
    }

    // print_rdie($aagent);
  }

  return $good_pop;
}

/**
 * return int number of new good agent
 */
function sup_ga_merge_main_population(array &$main_pop, array &$res_pop, bool $doverbose = true): int
{
  global $pop_num;

  $good_pop = sup_ga_get_good_agents($main_pop, $res_pop);
  $good_num = count($good_pop);
  $main_pop = array_merge($main_pop, $good_pop);

  if ($good_num > 0) {
    if ($doverbose) echo "\t new=$good_num";
    else echo "$good_num ";
  }

  sup_ga_sort_population($main_pop);
  $main_pop = array_slice($main_pop, 0, $pop_num);

  return $good_num;
}




/**
 * return int number of new good agent
 */
function sup_ga_main_loop(
  int $max_gen,
  int $max_gen_delta,
  array &$main_pop,
  bool $dolongloop,
  bool $doverbose
): int {

  global $min_price_agent, $cheap_agents, $best_agents;

  // pre
  $pre_best_fit = PHP_INT_MAX;
  $pre_worst_fit = PHP_INT_MAX;
  $unchanged_loop = 0;
  $all_good = 0;
  $doing_stop = false;
  $new_good = 0;
  $fails_new_good = 0;

  for ($gen_loop = 0; $gen_loop < $max_gen; $gen_loop++) {

    // init array
    $mu_pop_a = array();
    $mu_pop_b = array();
    $mu_pop_c = array();
    $cr_pop_a = array();
    $cr_pop_b = array();
    $cr_pop_c = array();
    $loc_pop1 = array();
    $loc_pop2 = array();
    $loc_pop3 = array();
    $loc_pop_best = array();
    $loc_pop_worst = array();

    // sort ascending, lowest fitness at front
    sup_ga_sort_population($main_pop);

    // select + tournament
    $mate_pop = sup_ga_select($main_pop);

    // A
    $cr_pop_a = sup_ga_crossover($mate_pop);
    $mu_pop_a = sup_ga_mutation($cr_pop_a, 'cr');

    // B
    $mu_pop_b = sup_ga_mutation($mate_pop, 'mate');
    if (count($mu_pop_b) >= 3) $cr_pop_b = sup_ga_crossover($mu_pop_b);


    // merge all ops
    $res_pop = array_merge($cr_pop_a, $mu_pop_a, $cr_pop_b, $mu_pop_b, $cr_pop_c, $mu_pop_c, $loc_pop1, $loc_pop2, $loc_pop3, $loc_pop_best, $loc_pop_worst);
    sup_ga_compute_population($res_pop);
    // print_rdie('');

    // merge main pop, delete bad agents
    $new_good = sup_ga_merge_main_population($main_pop, $res_pop, $doverbose);
    $all_good += $new_good;
    // print_rdie($main_pop[0]);

    // auto extend loop
    // if ($new_good > 0) $max_gen = (int) round($max_gen * 1.05);
    if ($new_good > 0) {
      $inc_good = min(2, $new_good);
      if ($dolongloop && $gen_loop < MIN_GEN_LOOP) {
        $max_gen += $max_gen_delta * $inc_good;
        $unchanged_loop -= 100;
        $doing_stop = false;
        $fails_new_good = 0;
      }
    }

    // ga_sort_population($main_pop);

    // best agent
    $agent_best = $main_pop[0];
    $best_fitness = round((float) $agent_best['fitness'], 5);
    $best_price = (float) $agent_best['hpp_30'];
    $best_price = round($best_price);
    $best_ops = $agent_best['ops'] ?? '';

    // worst agent
    $last_idx = array_key_last($main_pop);
    $agent_worst = $main_pop[$last_idx];
    $worst_fitness = round((float) $agent_worst['fitness'], 5);
    $worst_price = (float) $agent_worst['hpp_30'];
    $worst_price = round($worst_price);

    if ($doverbose)
      echo "\n LOOP=$gen_loop of $max_gen \tbest=$best_price,$best_fitness \tworst=$worst_price,$worst_fitness";
    // print_rr(array_keys($main_pop));

    //----- LOOP control
    $del_price = abs($best_price - $worst_price);
    $del_fitness = abs($best_fitness - $worst_fitness);
    // if (is_zero($del_fitness)) break;
    if (is_zero($del_fitness)) $doing_stop = true;

    if (!is_zero($worst_fitness)) {
      $pro_fitness = (float) abs($del_fitness / $worst_fitness * 100);
      // if ($pro_fitness < 5) break;
      if ($pro_fitness < 5) $doing_stop = true;
      else {
        $doing_stop = false;
      }
    }

    // check if best fitness not changed after N loop
    $del_fit_pre_best = abs($pre_best_fit - $best_fitness);
    if (!is_zero($del_fit_pre_best)) {
      $pre_best_fit = $best_fitness;
      $unchanged_loop = 0;
      $doing_stop = false;
    }
    //--
    else {
      $unchanged_loop++;
      // if ($unchanged_loop > 1000) break;
      if ($unchanged_loop > 1000) $doing_stop = true;
    }

    // check if worst fitness not changed after N loop
    $del_fit_pre_worst = abs($pre_worst_fit - $worst_fitness);
    if (!is_zero($del_fit_pre_worst)) {
      $pre_worst_fit = $worst_fitness;
      $unchanged_loop = 0;
      $doing_stop = false;
    }

    if (sup_ga_is_good_agent_to_population($best_agents, $agent_best))
      $best_agents[] = $agent_best;

    //----- stopping
    if ($doing_stop) break;
  }


  return $all_good;
}
