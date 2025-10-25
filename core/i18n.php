<?php
// ==========================================================================
// VERSALLES RPG - MOTOR DE INTERNACIONALIZAÇÃO (i18n) (v2)
// FILOSOFIA: "FALE A LÍNGUA DO AVENTUREIRO"
// ==========================================================================
// Este script detecta a linguagem do usuário, carrega o arquivo de
// tradução correspondente e disponibiliza as strings para a aplicação.
// ==========================================================================


// --- 1. CONFIGURAÇÃO DE IDIOMAS ---

// Define os idiomas que o nosso site suporta.
// Os nomes devem corresponder exatamente aos nomes dos arquivos em /lang/
define('SUPPORTED_LANGS', ['pt_BR', 'en_US']);

// Define o idioma padrão caso a detecção falhe ou o idioma não seja suportado.
define('DEFAULT_LANG', 'pt_BR');


// --- 2. LÓGICA DE DETECÇÃO DE IDIOMA ---

$lang = DEFAULT_LANG; // Começa com o padrão

// Prioridade 1: O usuário já escolheu um idioma e ele está na sessão?
if (isset($_SESSION['lang']) && in_array($_SESSION['lang'], SUPPORTED_LANGS)) {
    $lang = $_SESSION['lang'];
}
// Prioridade 2: Detectar o idioma do navegador do usuário.
elseif (isset($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
    // Pega a primeira linguagem da lista (ex: "pt-BR,pt;q=0.9,en-US;...")
    $browser_lang = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 5);
    // Converte o formato "pt-BR" para "pt_BR" para corresponder aos nossos arquivos.
    $formatted_lang = str_replace('-', '_', $browser_lang);

    if (in_array($formatted_lang, SUPPORTED_LANGS)) {
        $lang = $formatted_lang;
    }
}


// --- 3. CARREGAMENTO DO ARQUIVO DE TRADUÇÃO ---

// Define o caminho para o arquivo de idioma a ser carregado.
$lang_file_path = __DIR__ . '/../lang/' . $lang . '.php';

// Define o caminho para o arquivo de idioma padrão como fallback.
$default_lang_file_path = __DIR__ . '/../lang/' . DEFAULT_LANG . '.php';

// Variável global que será usada pela função trans() em functions.php
global $translations;

// Tenta carregar o arquivo do idioma detectado. Se falhar, carrega o padrão.
if (file_exists($lang_file_path)) {
    $translations = require_once $lang_file_path;
} else {
    $translations = require_once $default_lang_file_path;
}