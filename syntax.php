<?php
/**
 * DokuWiki Plugin br (Syntax Component)
 *
 * Enables <br>, <br/>, <br /> tags
 *
 * @license GPL 2 http://www.gnu.org/licenses/gpl-2.0.html
 * @author  Your Name
 */

class syntax_plugin_br extends DokuWiki_Syntax_Plugin {

    /**
     * 置換タイプ（単体タグ）
     */
    public function getType() {
        return 'substition';
    }

    /**
     * 段落の扱い
     * normal = 段落の中でも使える
     */
    public function getPType() {
        return 'normal';
    }

    /**
     * ソート順
     */
    public function getSort() {
        return 150;
    }

    /**
     * パターン登録
     * <br> <br/> <br /> などに対応
     */
    public function connectTo($mode) {
        $this->Lexer->addSpecialPattern('<br\s*/?\s*>', $mode, 'plugin_br');
    }

    /**
     * マッチ処理
     */
    public function handle($match, $state, $pos, Doku_Handler $handler) {
        // 特にデータは不要なので空で返す
        return array();
    }

    /**
     * レンダリング
     */
    public function render($format, Doku_Renderer $renderer, $data) {
        if ($format !== 'xhtml') {
            return false;
        }

        // XHTML準拠の <br /> を出力
        $renderer->doc .= '<br />';
        return true;
    }
}