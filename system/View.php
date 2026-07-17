<?php

class View
{
    /**
     * Base path for page view files
     * @var string
     */
    protected static $viewPath = '/views/pages/';

    /**
     * Base path for template layout files
     * @var string
     */
    protected static $templatePath = '/views/templates/';

    /**
     * Base path for component files
     * @var string
     */
    protected static $componentPath = '/views/components/';

    /**
     * Render a view file with Caramel template support
     *
     * Supports:
     *   @template('name')              — extend a layout
     *   @recipe('name') ... @endrecipe — define a content section
     *   @taste('name')                 — output a section in the layout
     *   @include('name')              — include a component
     *
     * @param string $name   View name (e.g. 'index' loads views/pages/index.php)
     * @param array  $data   Data to pass to the view
     * @return string        Rendered HTML content
     */
    public static function render($name, $data = [])
    {
        $viewFile = BASE_PATH . self::$viewPath . $name . '.php';

        if (!file_exists($viewFile)) {
            http_response_code(500);
            return "<h1>500 - Internal Server Error</h1><p>View not found: views/pages/{$name}.php</p>";
        }

        // Read the raw view content
        $content = file_get_contents($viewFile);

        // Detect @template('name')
        $templateName = self::parseTemplate($content);

        // If no template is declared, just process and return the content directly
        if ($templateName === null) {
            return self::processContent($content, $data);
        }

        // Extract all @recipe('name') ... @endrecipe blocks
        $recipes = self::parseRecipes($content);

        // Load the template layout
        $templateFile = BASE_PATH . self::$templatePath . $templateName . '.php';

        if (!file_exists($templateFile)) {
            http_response_code(500);
            return "<h1>500 - Internal Server Error</h1><p>Template not found: views/templates/{$templateName}.php</p>";
        }

        $layout = file_get_contents($templateFile);

        // Replace @taste('name') with stored recipe content
        $output = self::replaceTastes($layout, $recipes);

        // Process any remaining directives (includes, etc.)
        $output = self::processContent($output, $data);

        return $output;
    }

    /**
     * Parse @template('name') from the view content
     *
     * @param string $content  Raw view content
     * @return string|null     Template name, or null if not found
     */
    protected static function parseTemplate(&$content)
    {
        if (preg_match('/@template\s*\(\s*[\'"](.+?)[\'"]\s*\)/', $content, $matches)) {
            // Remove the @template line from content
            $content = preg_replace('/@template\s*\(\s*[\'"](.+?)[\'"]\s*\)\s*\n?/', '', $content);
            return $matches[1];
        }

        return null;
    }

    /**
     * Parse all @recipe('name') ... @endrecipe blocks
     *
     * @param string $content  Raw view content
     * @return array           Associative array of recipe name => content
     */
    protected static function parseRecipes($content)
    {
        $recipes = [];

        // Match @recipe('name') ... @endrecipe (supports multiline, non-greedy)
        preg_match_all(
            '/@recipe\s*\(\s*[\'"](.+?)[\'"]\s*\)\s*\n?(.*?)@endrecipe/s',
            $content,
            $matches,
            PREG_SET_ORDER
        );

        foreach ($matches as $match) {
            $recipeName = $match[1];
            $recipeContent = $match[2];

            // Remove trailing newline before @endrecipe if present
            $recipeContent = rtrim($recipeContent, "\n");

            $recipes[$recipeName] = $recipeContent;
        }

        return $recipes;
    }

    /**
     * Replace all @taste('name') directives with corresponding recipe content
     *
     * @param string $layout   Template layout content
     * @param array  $recipes  Recipe name => content mapping
     * @return string          Layout with tastes replaced
     */
    protected static function replaceTastes($layout, $recipes)
    {
        return preg_replace_callback(
            '/@taste\s*\(\s*[\'"](.+?)[\'"]\s*\)/',
            function ($matches) use ($recipes) {
                $name = $matches[1];
                return $recipes[$name] ?? '';
            },
            $layout
        );
    }

    /**
     * Process content for non-template directives
     *
     * Handles @include and PHP execution via output buffering (no eval).
     *
     * @param string $content  Content to process
     * @param array  $data     Data to extract as variables
     * @return string          Processed content
     */
    protected static function processContent($content, $data = [])
    {
        // Process @include('name') directives
        $content = preg_replace_callback(
            '/@include\s*\(\s*[\'"](.+?)[\'"]\s*\)/',
            function ($matches) {
                return self::renderComponent($matches[1]);
            },
            $content
        );

        return $content;
    }

    /**
     * Render a component file from views/components/
     *
     * @param string $name  Component name (e.g. 'header' loads views/components/header.php)
     * @return string       Rendered component HTML
     */
    public static function renderComponent($name)
    {
        $componentFile = BASE_PATH . self::$componentPath . $name . '.php';

        if (!file_exists($componentFile)) {
            return "<!-- Component not found: {$name} -->";
        }

        return file_get_contents($componentFile);
    }

    /**
     * Check if a view file exists
     *
     * @param string $name  View name
     * @return bool
     */
    public static function exists($name)
    {
        $viewFile = BASE_PATH . self::$viewPath . $name . '.php';
        return file_exists($viewFile);
    }
}
