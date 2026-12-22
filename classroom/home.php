<?php
session_start();

$openClassroomDir = __DIR__."/../../openClassroom";
if(is_dir($openClassroomDir)){
    require __DIR__."/../../vendor/autoload.php";
    require __DIR__."/../../bootstrap.php";
} else {
    require __DIR__."/../vendor/autoload.php";
    require __DIR__."/../bootstrap.php";
}
use Dotenv\Dotenv;
// load data from .env file
$dir  = is_file('/run/secrets/app_env') ? '/run/secrets' : __DIR__ . '/../';
$file = is_file('/run/secrets/app_env') ? 'app_env'      : '.env';
Dotenv::createImmutable($dir, $file)->safeLoad();

// load demoStudent name from .env file or set it to default demoStudent
$demoStudent = !empty($_ENV['VS_DEMOSTUDENT']) ? $_ENV['VS_DEMOSTUDENT'] : 'demostudent';
// Optional client-wide display name override (frontend-only, does not change DB pseudo)
$demoStudentDisplay = !empty($_ENV['DEMOSTUDENT_DISPLAY']) ? $_ENV['DEMOSTUDENT_DISPLAY'] : '';
$onboardingEnabled = filter_var($_ENV['VS_ONBOARDING_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false';

if (isset($_SESSION['idProf'])) {
    $user = $entityManager->getRepository('User\Entity\User')
        ->find($_SESSION['idProf']);
} else if (isset($_SESSION['id'])) {
    $user = $entityManager->getRepository('User\Entity\User')
        ->find($_SESSION['id']);
}
if (empty($user)) {
   header("Location: /classroom/login.php");
}

require_once(__DIR__ . "/header.html");

// add script tag with demoStudent name to make it available on the whole site
$demoStudent = str_replace('"', '', $demoStudent);
$demoStudentDisplay = str_replace('"', '', $demoStudentDisplay);
// Languages offered by the settings modals: the shipped translations, narrowed by the host app's $classroomLangs if set
$shippedLangs = array_map('basename', array_filter(glob(__DIR__ . '/assets/lang/*'), 'is_dir'));
$classroomLangs = (isset($classroomLangs) ? array_values(array_intersect($classroomLangs, $shippedLangs)) : []) ?: $shippedLangs;
$classroomLangsJson = json_encode($classroomLangs, JSON_HEX_TAG);
echo "<script>const demoStudentName = `{$demoStudent}`; const demoStudentDisplayDefault = `{$demoStudentDisplay}`; const onboardingEnabled = {$onboardingEnabled}; const classroomLangs = {$classroomLangsJson};</script>";

require_once(__DIR__ . "/home.html");

