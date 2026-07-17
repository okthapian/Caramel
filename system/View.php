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
     *   @template('name')                       — extend a layout
     *   @setlang('locale')                      — set the active language locale
     *   @php ... @endphp                        — execute PHP code blocks
     *   {{ $var }}                              — echo a variable (with htmlspecialchars)
     *   {!! $var !!}                            — echo a variable (raw, no escaping)
     *   @recipe('name') ... @endrecipe          — define a content section (block)
     *   @recipe('name', 'value')                — define a key-value pair (inline)
     *   @taste('name')                          — output a section in the layout
     *   @include('name')                        — include a component (inherits scope)
     *   @render('name', ['key' => 'value'])     — include a component (isolated scope)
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

        // Process @setlang('locale') directive — must run before @php blocks
        $content = self::parseSetLang($content);

        // Detect @template('name')
        $templateName = self::parseTemplate($content);

        // If no template is declared, just process and return the content directly
        if ($templateName === null) {
            return self::processContent($content, $data);
        }

        // Process @php ... @endphp blocks in the view content (before recipe extraction)
        $content = self::processPhpBlocks($content, $data);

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

        // Process any remaining directives (includes, echo tags, etc.)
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
     * Parse all @recipe directives
     *
     * Supports two forms:
     *   @recipe('name', 'value')              — inline key-value pair
     *   @recipe('name') ... @endrecipe        — block content section
     *
     * @param string $content  Raw view content
     * @return array           Associative array of recipe name => content
     */
    protected static function parseRecipes($content)
    {
        $recipes = [];

        // First, match inline @recipe('name', 'value') — single-value pairs
        preg_match_all(
            '/@recipe\s*\(\s*[\'"](.+?)[\'"]\s*,\s*[\'"](.+?)[\'"]\s*\)/',
            $content,
            $inlineMatches,
            PREG_SET_ORDER
        );

        foreach ($inlineMatches as $match) {
            $recipes[$match[1]] = $match[2];
        }

        // Then, match block @recipe('name') ... @endrecipe (supports multiline, non-greedy)
        preg_match_all(
            '/@recipe\s*\(\s*[\'"](.+?)[\'"]\s*\)\s*\n?(.*?)@endrecipe/s',
            $content,
            $blockMatches,
            PREG_SET_ORDER
        );

        foreach ($blockMatches as $match) {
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
     * Parse @setlang('locale') directive and set the active language
     *
     * This must be processed before any @php blocks so that lang() calls
     * within those blocks use the correct locale.
     *
     * @param string $content  Raw view content
     * @return string          Content with @setlang removed
     */
    protected static function parseSetLang(&$content)
    {
        $content = preg_replace_callback(
            '/@setlang\s*\(\s*[\'"](.+?)[\'"]\s*\)\s*\n?/',
            function ($matches) {
                Lang::setLocale($matches[1]);
                return '';
            },
            $content
        );

        return $content;
    }

    /**
     * Process @php ... @endphp blocks
     *
     * Executes PHP code within @php/@endphp tags using output buffering.
     * Variables defined in $data are available inside the PHP block,
     * and any new variables created are captured and returned for use
     * in subsequent template rendering (e.g. {{ $var }}).
     *
     * @param string $content  Content containing @php blocks
     * @param array  &$data    Data array — new variables are merged back
     * @return string          Content with @php blocks replaced by their output
     */
    protected static function processPhpBlocks($content, &$data = [])
    {
        $content = preg_replace_callback(
            '/@php\s*\n?(.*?)@endphp/s',
            function ($matches) use (&$data) {
                $phpCode = $matches[1];

                // Extract existing data as variables
                extract($data, EXTR_SKIP);

                // Capture output
                ob_start();

                // Execute the PHP code
                eval($phpCode);

                $output = ob_get_clean();

                // Capture any newly defined variables back into $data
                // We use get_defined_vars() and filter out known variables
                $definedVars = get_defined_vars();
                unset($definedVars['matches'], $definedVars['data'], $definedVars['phpCode'], $definedVars['output']);
                $data = array_merge($data, $definedVars);

                return $output;
            },
            $content
        );

        return $content;
    }

    /**
     * Process content for non-template directives
     *
     * Handles @include, @render, {{ }} echo tags, and {!! !!} raw echo tags.
     *
     * @param string $content  Content to process
     * @param array  $data     Data to extract as variables
     * @return string          Processed content
     */
    protected static function processContent($content, $data = [])
    {
        // Process @php ... @endphp blocks (if any remain in non-template views)
        $content = self::processPhpBlocks($content, $data);

        // Process @render('name', ['key'=>'value']) directives — isolated scope include
        $content = preg_replace_callback(
            '/@render\s*\(\s*[\'"](.+?)[\'"]\s*,\s*(\[.+?\])\s*\)/',
            function ($matches) {
                $componentName = $matches[1];
                // Safely evaluate the array expression
                $renderData = self::parseArrayExpression($matches[2]);
                return self::renderIsolatedComponent($componentName, $renderData);
            },
            $content
        );

        // Process @render('name') without data — isolated scope include (no variables)
        $content = preg_replace_callback(
            '/@render\s*\(\s*[\'"](.+?)[\'"]\s*\)/',
            function ($matches) {
                return self::renderIsolatedComponent($matches[1], []);
            },
            $content
        );

        // Process @include('name') directives
        $content = preg_replace_callback(
            '/@include\s*\(\s*[\'"](.+?)[\'"]\s*\)/',
            function ($matches) {
                return self::renderComponent($matches[1]);
            },
            $content
        );

        // Process {!! $var !!} — raw echo (no escaping)
        $content = preg_replace_callback(
            '/\{!!\s*(.+?)\s*!!\}/',
            function ($matches) use ($data) {
                return self::evaluateEcho($matches[1], $data, false);
            },
            $content
        );

        // Process {{ $var }} — escaped echo (htmlspecialchars)
        $content = preg_replace_callback(
            '/\{\{\s*(.+?)\s*\}\}/',
            function ($matches) use ($data) {
                return self::evaluateEcho($matches[1], $data, true);
            },
            $content
        );

        return $content;
    }

    /**
     * Evaluate an echo expression from {{ }} or {!! !!} tags
     *
     * Supports:
     *   - Simple variables: {{ $name }}
     *   - Function calls: {{ lang('sort.welcome') }}
     *   - Expressions: {{ $a . ' ' . $b }}
     *
     * @param string $expression  The expression to evaluate
     * @param array  $data        Variables available in scope
     * @param bool   $escape      Whether to apply htmlspecialchars
     * @return string             The evaluated result
     */
    protected static function evaluateEcho($expression, $data, $escape = true)
    {
        extract($data, EXTR_SKIP);

        try {
            ob_start();
            $result = eval('return ' . $expression . ';');
            ob_end_clean();

            if ($result === null) {
                return '';
            }

            return $escape ? htmlspecialchars((string) $result, ENT_QUOTES, 'UTF-8') : (string) $result;
        } catch (\Throwable $e) {
            ob_end_clean();
            return '';
        }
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
     * Render a component file with an isolated variable scope
     *
     * Unlike @include which inherits parent variables, @render only passes
     * the explicitly provided data array. This ensures clean, predictable
     * component rendering.
     *
     * @param string $name  Component name (e.g. 'navbar' loads views/components/navbar.php)
     * @param array  $data  Data to extract as variables within the component
     * @return string       Rendered component HTML
     */
    public static function renderIsolatedComponent($name, $data = [])
    {
        $componentFile = BASE_PATH . self::$componentPath . $name . '.php';

        if (!file_exists($componentFile)) {
            return "<!-- Component not found: {$name} -->";
        }

        // Use output buffering with extract to render PHP component in isolated scope
        extract($data, EXTR_SKIP);
        ob_start();
        include $componentFile;
        return ob_get_clean();
    }

    /**
     * Parse a PHP array expression string into an actual array
     *
     * Safely evaluates simple array expressions like ['key' => 'value', 'key2' => 'value2']
     *
     * @param string $expression  The array expression string
     * @return array              Parsed array, or empty array on failure
     */
    protected static function parseArrayExpression($expression)
    {
        // Only allow safe characters: brackets, quotes, arrows, commas, alphanumeric, dots, dashes, underscores, slashes, spaces
        if (preg_match('/[^a-zA-Z0-9\s\[\]\(\)\'\"=\>,._\-\/\\\\:]/', $expression)) {
            return [];
        }

        try {
            $result = eval('return ' . $expression . ';');
            return is_array($result) ? $result : [];
        } catch (\Throwable $e) {
            return [];
        }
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
