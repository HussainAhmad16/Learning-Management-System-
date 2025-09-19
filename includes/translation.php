<?php
use DElfimov\Translate\Translate;
use DElfimov\Translate\Loader\PhpFilesLoader;
use Monolog\Logger; // PSR-3 logger, not required
use Monolog\Handler\StreamHandler;

$log = new Logger('Translate');
$log->pushHandler(new StreamHandler('path/to/your.log', Logger::WARNING));

$t = new Translate(
    new PhpFilesLoader(__DIR__ . "/path/to/your/translation/files"),
    [
        "default" => "en",
        "available" => ["en", "ur", "arabic"],
    ],
    $log // optional
);

function translateText($text, $language) {
    global $t;
    $t->setLanguage($language);
    return $t->t($text);
}
?>
