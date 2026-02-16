<?php
use Bitrix\Main\Page\Asset;

require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

$asset = Asset::getInstance();
$asset->addString('<meta charset="utf-8" />');
$asset->addString('<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />');
$asset->addString('<meta name="viewport" content="width=device-width, initial-scale=1.0" />');
$asset->addString('<meta name="format-detection" content="telephone=no" />');
$asset->addString('<meta http-equiv="x-dns-prefetch-control" content="on" />');
$asset->addString('<link rel="dns-prefetch" href="https://ws.tildacdn.com" />');
$asset->addString('<link rel="preconnect" href="https://fonts.gstatic.com" />');
$asset->addString('<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100..900&subset=latin,cyrillic" rel="stylesheet" />');
$asset->addString('<script src="https://neo.tildacdn.com/js/tilda-fallback-1.0.min.js" async charset="utf-8"></script>');

$asset->addCss('/landing/css/tilda-grid-3.0.min.css');
$asset->addCss('/landing/css/tilda-blocks-page103414686.min.css');
$asset->addCss('/landing/css/tilda-animation-2.0.min.css');
$asset->addCss('/landing/css/tilda-quiz-form-1.1.min.css');
$asset->addCss('/landing/css/tilda-forms-1.0.min.css');
$asset->addCss('/landing/css/tilda-popup-1.1.min.css');

$asset->addJs('/landing/js/tilda-polyfill-1.0.min.js');
$asset->addJs('/landing/js/tilda-scripts-3.0.min.js');
$asset->addJs('/landing/js/tilda-blocks-page103414686.min.js');
$asset->addJs('/landing/js/lazyload-1.3.min.export.js');
$asset->addJs('/landing/js/tilda-animation-2.0.min.js');
$asset->addJs('/landing/js/tilda-zero-1.1.min.js');
$asset->addJs('/landing/js/tilda-video-1.0.min.js');
$asset->addJs('/landing/js/tilda-video-processor-1.0.min.js');
$asset->addJs('/landing/js/tilda-step-manager-1.0.min.js');
$asset->addJs('/landing/js/tilda-quiz-form-1.0.min.js');
$asset->addJs('/landing/js/tilda-forms-1.0.min.js');
$asset->addJs('/landing/js/tilda-popup-1.0.min.js');
$asset->addJs('/landing/js/tilda-zero-forms-1.0.min.js');
$asset->addJs('/landing/js/tilda-zero-scale-1.0.min.js');
$asset->addJs('/landing/js/tilda-events-1.0.min.js');
$asset->addJs('/landing/js/landing-b24-integration.js');

$asset->addString('<script>
function t_onReady(func){if(document.readyState!=="loading"){func();}else{document.addEventListener("DOMContentLoaded",func);}}
function t_onFuncLoad(funcName,okFunc,time){if(typeof window[funcName]==="function"){okFunc();}else{setTimeout(function(){t_onFuncLoad(funcName,okFunc,time);},(time||100));}}
</script>');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <title>Франшиза</title>
    <?php $APPLICATION->ShowHead(); ?>
</head>
<body class="t-body" style="margin:0;">
<?php $APPLICATION->ShowPanel(); ?>
<script>window.landingBitrixSessid = '<?=CUtil::JSEscape(bitrix_sessid())?>';</script>
<?php
$bodyFile = __DIR__ . '/files/page103414686body.html';
if (is_file($bodyFile)) {
    readfile($bodyFile);
}
?>
</body>
</html>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_after.php';
