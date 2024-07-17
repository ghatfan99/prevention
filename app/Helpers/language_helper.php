<?php

if (!function_exists('translate')) {

	/**
	 * translate
	 *
	 * @param  mixed $code_text
	 * @param  mixed $code_lang
	 * @return mixed
	 */
	function translate(string $code_text, string $code_lang = "fr")
	{
		$code_lang = (empty($code_lang) || strtolower(getLanguage()) != strtolower("fr")) ? getLanguage() : $code_lang;

		$source_html = APPPATH . 'i18n/lang_' . strtolower($code_lang) . '.php';
		if (file_exists($source_html)) {
			# Create a DOM parser object
			$dom = new \DOMDocument();

			# load HTML File
			@$dom->loadHTMLFile($source_html);
			$html_text = null;
			# Iterate over all the <a> tags
			foreach ($dom->getElementsByTagName('a') as $link) {
				# search the html text of code_text
				$codeAttib = $link->getAttribute('code');
				if (strtolower($codeAttib) == strtolower($code_text)) {
					$html_text = $link->nodeValue;
					break;
				}
			}

			if (!empty($html_text)) {
				//return utf8_decode($html_text);
				return mb_convert_encoding($html_text, 'ISO-8859-1', 'UTF-8');
			}
		}

		return null;
	}

	/**
	 * getLanguage
	 * 
	 * obtenir la langue à appliquer à l'application
	 *
	 * @return string
	 */
	function getLanguage()
	{
		//log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '(  )');

		if (isset($_COOKIE[getCookieNameLanguage()])) {
			return $_COOKIE[getCookieNameLanguage()];
		} else {
			return 'fr'; //langue par défaut
		}
	}

	/**
	 * getCookieLanguage
	 * 
	 * obtenir obtenir le nom du cookie la langue
	 *
	 * @return string
	 */
	function getCookieNameLanguage()
	{
		//log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '(  )');

		$cookie_name = 'lang_app';
		if (!empty(base_url())) {
			$cookie_name = 'lang_' . md5(base_url());
		}
		return $cookie_name;
	}
}
