<?php

declare(strict_types=1);


function print_rdie(mixed $a)
{
  print_r($a);
  $aa = debug_backtrace();
  if (isset($aa[0])) {
    // print_r($aa[0]);
    echo "\n\n CALLER:";
    for ($i = 0; $i < 5; $i++) {
      if (!isset($aa[$i])) continue;
      $afile = $aa[$i]['file'];
      $aline = $aa[$i]['line'];
      echo "\n$afile --- $aline";
    }
    echo "\n\n";
  }
  die();
}

function print_rr(mixed $a)
{
  print_r($a);
  $aa = debug_backtrace();
  if (isset($aa[0])) {
    // print_r($aa[0]);
    echo "\n\n CALLER:";
    for ($i = 0; $i < 5; $i++) {
      if (!isset($aa[$i])) continue;
      $afile = $aa[$i]['file'];
      $aline = $aa[$i]['line'];
      echo "\n$afile --- $aline";
    }
    echo "\n\n";
  }
  // die();
}

function array_shuffle(array &$src)
{
  global $prng;
  $prng->shuffle_array($src);
  $prng->shuffle_array($src);
  // shuffle($src);
  // shuffle($src);
  $src = array_values($src);
}

function is_zero(int|float $a, int $precision = 5): bool
{
  $aa = abs($a * pow(10, $precision));
  return $aa < 1;
}


function random_normal_standard(): float
{
  global $prng;

  // Box-Muller: always exactly 2 draws, no loop
  $u1 = $prng->get_float(0.0, 1.0); // [0, 1)
  $u2 = $prng->get_float(0.0, 1.0);

  // 1 - u1 is in (0, 1], so log() never sees 0
  return sqrt(-2.0 * log(1.0 - $u1)) * cos(2.0 * M_PI * $u2);
}

function random_float(float $min, float $max): float
{
  global $prng;
  $amin = min($min, $max);
  $amax = max($min, $max);
  // return (float) $prng->get_float($amin, $amax);

  if ($amin === $amax) {
    return $amin;
  }

  $mean = ($amin + $amax) / 2.0;
  $sigma = ($amax - $amin) / 4.0; // 6=normal, 4=lebar, 8=fokus di tengah
  $value = $mean + ($sigma * random_normal_standard());

  // Clamp, no loop
  return max($amin, min($amax, $value));
}

function random_integer(int $min, int $max): int
{
  global $prng;
  $amin = min($min, $max);
  $amax = max($min, $max);
  // return (int) $prng->get_int($amin, $amax);

  $mean = ($amin + $amax) / 2.0;
  // +1 because rounding covers [min - 0.5, max + 0.5]
  $sigma = ($amax - $amin + 1) / 4.0; // 6=normal, 4=lebar, 8=fokus di tengah
  $value = (int) round($mean + ($sigma * random_normal_standard()));

  // Clamp, no loop
  return max($amin, min($amax, $value));
}

function is_target_age_starter(): bool
{
  global $target_age;
  return $target_age == 'starter';
}

function is_target_age_grower(): bool
{
  global $target_age;
  return $target_age == 'grower';
}

function is_target_age_finisher(): bool
{
  global $target_age;
  return $target_age == 'finisher';
}

function is_target_age_grower_finisher(): bool
{
  global $target_age;
  return $target_age == 'finisher' || $target_age == 'grower';
}

function is_target_age_sow(): bool
{
  global $target_age;
  return $target_age == 'sow' || $target_age == 'bunting' || $target_age == 'nyusui';
}

// crum591, crum592, cp112, kons152, kons157, pur551
function is_agent_mat_part_exists(array $aagent, string $amat_name = 'crum591'): bool
{
  if (!isset($aagent['mats'])) return false;
  if (!isset($aagent['mats'][$amat_name])) return false;
  return $aagent['mats'][$amat_name]['part'] > 0;
}


function calculate_rms(array $values): float
{
  $count = count($values);

  if ($count === 0) {
    throw new InvalidArgumentException('Array must not be empty.');
  }

  $sum = 0.0;

  // Accumulate squares directly, no intermediate array
  foreach ($values as $value) {
    $sum += $value * $value;
  }

  return sqrt($sum / $count);
}


function round_near(float $number, float $near = 1000): float
{
  return round($number / $near) * $near;
}


function is_mat_for_starter(string $mat_name)
{
  $mat_name = strtolower($mat_name);
  return $mat_name == 'crum591' || $mat_name == 'pur551';
}

function is_mat_for_grower_finisher(string $mat_name)
{
  $mat_name = strtolower($mat_name);
  return $mat_name == 'crum592' || $mat_name == 'cp112' || $mat_name == 'kons152';
}

function is_mat_for_sow(string $mat_name)
{
  $mat_name = strtolower($mat_name);
  return $mat_name == 'kons157';
}


function is_mat_used_by_agent(array $aagent, string $amat_name): bool
{
  if (!isset($aagent['mats'][$amat_name])) return false;
  return $aagent['mats'][$amat_name]['part'] > 0 && $aagent['mats'][$amat_name]['part_percent'] > 3;
}


function get_fitmul_penalty_maxmin(float $pen_low, float $ag_val, float $maxmin_val): float
{
  $delta = abs($ag_val - $maxmin_val);
  $the_fitmul = $pen_low + ($delta / max($maxmin_val, 1));
  return $the_fitmul;
}


function str_contain_arr(string $astr, array $texts): bool
{
  $bstr = str_ireplace($texts, '', $astr);
  return strcasecmp($astr, $bstr) !== 0;
}


function mod_material_max_min_perc(string $mat_name, float $amax, float $amin = 0.0)
{
  global $master_matr_arr;

  if (!isset($master_matr_arr[$mat_name])) return;

  $bmin = min($amin, $amax);
  $bmax = max($amin, $amax);
  $bmin = min(max($bmin, 0), 100);
  $bmax = min(max($bmax, 0), 100);
  $master_matr_arr[$mat_name]['minperc'] = $bmin;
  $master_matr_arr[$mat_name]['maxperc'] = $bmax;
}

function mod_material_amust_max_min_perc(string $mat_name, float $amax, float $amin = 0.0)
{
  global $master_matr_arr;

  if (!isset($master_matr_arr[$mat_name])) return;

  // set amust
  $master_matr_arr[$mat_name]['amust'] = 1;

  $bmin = min($amin, $amax);
  $bmax = max($amin, $amax);
  $bmin = min(max($bmin, 0), 100);
  $bmax = min(max($bmax, 0), 100);
  $master_matr_arr[$mat_name]['minperc'] = $bmin;
  $master_matr_arr[$mat_name]['maxperc'] = $bmax;
}


/**
 * multiply by 4,
 * assumed that concentrate only used at max 25%
 */
function mod_material_max_min_perc__concentrate(string $mat_name, float $amax, float $amin = 0.0)
{
  global $master_matr_arr;

  if (!isset($master_matr_arr[$mat_name])) return;

  $bmin = min($amin, $amax);
  $bmax = max($amin, $amax);
  $bmin = $bmin * 4;
  $bmax = $bmax * 4;
  $bmin = min(max($bmin, 0), 100);
  $bmax = min(max($bmax, 0), 100);
  $master_matr_arr[$mat_name]['minperc'] = $bmin;
  $master_matr_arr[$mat_name]['maxperc'] = $bmax;
}
