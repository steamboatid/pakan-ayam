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

function random_float(float $min, float $max): float
{
  global $prng;
  $amin = min($min, $max);
  $amax = max($min, $max);
  // return (float) (new Random\Randomizer())->getFloat($amin, $amax);
  return (float) $prng->get_float($amin, $amax);
}

function random_integer(int $min, int $max): float
{
  global $prng;
  $amin = min($min, $max);
  $amax = max($min, $max);
  return (float) $prng->get_int($amin, $amax);
}

function is_ayam_starter(): bool
{
  global $ayam_target;
  return $ayam_target == 'starter';
}

// function is_ayam_grower(): bool
// {
//   global $ayam_target;
//   return $ayam_target == 'grower';
// }

function is_ayam_finisher(): bool
{
  global $ayam_target;
  return $ayam_target == 'finisher';
}

function is_ayam_grower_finisher(): bool
{
  global $ayam_target;
  return $ayam_target == 'finisher' || $ayam_target == 'grower';
}

// function is_ayam_sow(): bool
// {
//   global $ayam_target;
//   return $ayam_target == 'sow' || $ayam_target == 'bunting' || $ayam_target == 'nyusui';
// }

// crum591, crum592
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
  return $mat_name == 'crum592' || $mat_name == 'kons152';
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

  $master_matr_arr[$mat_name]['maxperc'] = $amax;
  $master_matr_arr[$mat_name]['minperc'] = $amin;
}
