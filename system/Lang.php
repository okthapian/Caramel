<?php

/**
 * Caramel Framework - Language / Translation System
 *
 * Provides multi-language support with simple file-based translations.
 *
 * Language files are stored in: languages/{locale}/{group}.php
 * Each file returns an associative array of key => value translations.
 *
 * Usage:
 *   Lang::setLocale('en');
 *   Lang::get('sort.welcome');                        // "Welcome to Caramel Framework!"
 *   Lang::get('sort.sayhello', ['name' => 'Iqbal']);  // "Hello, Iqbal!"
 *
 * In views:
 *   @setlang('en')
 *   {{ lang('sort.welcome') }}
 */

class Lang
{
    /**
     * Current active locale
     * @var string
     */
    protected static $locale = 'en';

    /**
     * Fallback locale when a key is not found in the current locale
     * @var string
     */
    protected static $fallback = 'en';

    /**
     * Base path for language files
     * @var string
     */
    protected static $langPath = '/languages/';

    /**
     * Cache of loaded language groups
     * @var array
     */
    protected static $loaded = [];

    /**
     * Set the current locale
     *
     * @param string $locale  Locale code (e.g. 'en', 'id', 'fr')
     * @return void
     */
    public static function setLocale($locale)
    {
        self::$locale = $locale;
    }

    /**
     * Get the current locale
     *
     * @return string
     */
    public static function getLocale()
    {
        return self::$locale;
    }

    /**
     * Set the fallback locale
     *
     * @param string $locale  Fallback locale code
     * @return void
     */
    public static function setFallback($locale)
    {
        self::$fallback = $locale;
    }

    /**
     * Get the fallback locale
     *
     * @return string
     */
    public static function getFallback()
    {
        return self::$fallback;
    }

    /**
     * Get a translated string by key
     *
     * Key format: 'group.key' (e.g. 'sort.welcome')
     * The group corresponds to the filename in languages/{locale}/
     *
     * Supports placeholder replacement:
     *   Lang::get('sort.sayhello', ['name' => 'Iqbal'])
     *   If translation is "Hello, :name!" → returns "Hello, Iqbal!"
     *
     * @param string $key          Translation key in 'group.key' format
     * @param array  $replacements Placeholder replacements (key => value)
     * @return string              Translated string, or the key if not found
     */
    public static function get($key, $replacements = [])
    {
        // Split key into group and item (e.g. 'sort.welcome' → ['sort', 'welcome'])
        if (strpos($key, '.') === false) {
            return $key;
        }

        list($group, $item) = explode('.', $key, 2);

        // Try current locale first
        $value = self::resolve($group, $item, self::$locale);

        // If not found, try fallback locale
        if ($value === null && self::$locale !== self::$fallback) {
            $value = self::resolve($group, $item, self::$fallback);
        }

        // If still not found, return the key itself
        if ($value === null) {
            return $key;
        }

        // Replace placeholders (:name, :count, etc.)
        if (!empty($replacements)) {
            foreach ($replacements as $placeholder => $replacement) {
                $value = str_replace(':' . $placeholder, $replacement, $value);
            }
        }

        return $value;
    }

    /**
     * Resolve a translation value from a specific locale
     *
     * @param string $group   Language group (filename without .php)
     * @param string $item    Translation key within the group
     * @param string $locale  Locale to search in
     * @return string|null    Translation value or null if not found
     */
    protected static function resolve($group, $item, $locale)
    {
        // Load the language group if not cached
        self::load($group, $locale);

        $cacheKey = $locale . '.' . $group;

        if (isset(self::$loaded[$cacheKey][$item])) {
            return self::$loaded[$cacheKey][$item];
        }

        // Support nested keys with dot notation (e.g. 'sort.errors.required')
        $value = self::getNestedValue(self::$loaded[$cacheKey] ?? [], $item);

        return $value;
    }

    /**
     * Load a language group file into the cache
     *
     * @param string $group   Group name (e.g. 'sort')
     * @param string $locale  Locale (e.g. 'en')
     * @return void
     */
    protected static function load($group, $locale)
    {
        $cacheKey = $locale . '.' . $group;

        // Skip if already loaded
        if (isset(self::$loaded[$cacheKey])) {
            return;
        }

        $file = BASE_PATH . self::$langPath . $locale . '/' . $group . '.php';

        if (file_exists($file)) {
            $translations = require $file;
            self::$loaded[$cacheKey] = is_array($translations) ? $translations : [];
        } else {
            self::$loaded[$cacheKey] = [];
        }
    }

    /**
     * Get a value from a nested array using dot notation
     *
     * Supports keys like 'errors.required' to access $array['errors']['required']
     *
     * @param array  $array  The array to search
     * @param string $key    Dot-notated key
     * @return mixed|null    The value or null if not found
     */
    protected static function getNestedValue($array, $key)
    {
        $keys = explode('.', $key);

        foreach ($keys as $segment) {
            if (!is_array($array) || !array_key_exists($segment, $array)) {
                return null;
            }
            $array = $array[$segment];
        }

        return is_string($array) ? $array : null;
    }

    /**
     * Check if a translation key exists
     *
     * @param string $key     Translation key in 'group.key' format
     * @param string $locale  Optional locale to check (defaults to current)
     * @return bool
     */
    public static function has($key, $locale = null)
    {
        if (strpos($key, '.') === false) {
            return false;
        }

        list($group, $item) = explode('.', $key, 2);
        $locale = $locale ?: self::$locale;

        return self::resolve($group, $item, $locale) !== null;
    }
}

/**
 * Global helper function for translations
 *
 * @param string $key          Translation key in 'group.key' format
 * @param array  $replacements Placeholder replacements
 * @return string              Translated string
 */
function lang($key, $replacements = [])
{
    return Lang::get($key, $replacements);
}
