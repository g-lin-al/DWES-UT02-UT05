<?php

class Vista {
    protected string $footer_nombre;
    protected string $fecha;
    protected string $version;
    protected string $css;

    function __construct() {
        $this->footer_nombre = "GLA";
        $this->fecha = "2026/2027";
        $this->version = "0.4";
        $this->css = "CSS\style.css";
    }
    
    function htmlIni(string $lang) : string {
        return "<html lang='$lang'>";
    }

    function htmlFin() : string {
        return "
</html>";
    }

    function head(string $title) : string {
        return "
    <head>
        <meta http-equiv=\"Content-Type\" content=\"text/html;\" charset=\"utf-8\">
        <link href=\"{$this->css}\" rel=\"stylesheet\">
        <title>{$title}</title>
    </head>
        ";
    }

    function bodyIni() : string {
        return "
    <body>";
    }

    function bodyFin() : string {
        return "
    </body>";
    }

    function header(string $title, ?string $nombre_usuario=null) : string {
        $ret = "
        <header>
            <p>$title</p>
";
            if(isset($nombre_usuario)) {
                $ret .= "
                <form class=\"input-group w-50\">
                    <input type=\"text\" readonly disabled value=\"$nombre_usuario\">
                    <button type=\"submit\" name=\"action\" value=\"logout\">Desconectar</button>
                </form>";
            } else {
                $ret .= "
                <form class=\"input-group w-25\">
                    <input type=\"text\" name=\"user\" placeholder=\"Nombre\">
                    <input type=\"text\" name=\"pass\" placeholder=\"Contraseña\">
                    <button type=\"submit\" name=\"action\" value=\"login\">Conectar</button>
                </form>";
            }
        $ret .= "
        </header>";
        return $ret;
    }

    function navIni() : string {
    return "
        <nav>
        ";
    }

    function navFin() : string {
        return "
            </nav>";
    }

    function mainIni() : string {
        return "
        <main>";
    }

    function mainFin() : string {
        return "
        </main>";
    }

    function divIni(string $content='') : string {
        return "
            <div>
            $content
            ";
    }

    function divFin() : string {
        return "
            </div>";
    }

    function formIni() : string {
        return "
            <form>";
    }

    function formFin() : string {
        return "
            </form>";
    }

    function parrafo(string $contenido) : string {
        return "<p>$contenido</p>";
    }

    function titulo(int $indice, string $contenido) : string {
        return "
        <h$indice>$contenido</h$indice>
        ";
    }

    function select(array $data_as_key_value, string $name) : string {
        $phtml = "
                <select name='$name'>";
        foreach($data_as_key_value as $k => $v) {
        $phtml .= "
                    <option value='$k'>$v</option>";

        }
        $phtml .= "
                </select>";
        return $phtml;
    }

    function actionButton(string $label, string $actionName) : string {
        return "
                <button type='submit' name='action' value='$actionName'>$label</button>";
    }

    public function actionHref(string $text, string $actionName) : string {
        $href = "index.php?action={$actionName}";
        return $this->href($text, $href);
    }

    function infoBox(array $info, string $title="Info") : string {
        $phtml = "
            <table>
                <thead>
                    <tr>
                        <th>$title</th>
                    </tr>
                </thead>
                <tbody>";
            foreach($info as $i) {
                if(!is_string($i) && !is_numeric($i)) {
                    $i = '';
                }
                $phtml .= "
                    <tr>
                        <td>$i</td>
                    </tr>";
            }
        $phtml .= "
                </tbody>
            </table>";
        return $phtml;
    }

    public function href(string $text, string $href) : string {
        if(empty($href)) {
            $href = $text;
        }
        $phtml = "<a href=\"$href\">{$text}</a>";
        return $phtml;
    }

    function checkShowStatusDiv(?string $mensaje_estado) : string {
        $phtml = '';
        if(isset($mensaje_estado)) {
            $phtml = "
            <div class='status'>$mensaje_estado</div>
            ";
        }
        return $phtml;
    }

    function footer() : string {
        return "
        <footer>
            <span>{$this->footer_nombre} {$this->fecha} Version {$this->version}</span>
        </footer>";
    }
}