<?php

class Breadcrumb {
    private $items = [];

    public function addItem($text, $url = null) {
        $this->items[] = ['text' => $text, 'url' => $url];
    }

    public function render() {
        $output = '<ul class="breadcrumb">';
        $count = count($this->items);

        for ($i = 0; $i < $count; $i++) {
            $item = $this->items[$i];
            $output .= '<li>';

            if ($item['url']) {
                $output .= '<a href="' . $item['url'] . '">' . $item['text'] . '</a>';
            } else {
                $output .= $item['text'];
            }

            if ($i !== $count - 1) {
                $output .= '<span> > </span>';
            }

            $output .= '</li>';
        }

        $output .= '</ul>';
        echo $output;
    }
}

?>
<style>.breadcrumb {
    list-style: none;
    padding: 0;
    margin: 10px 0;
}

.breadcrumb li {
    display: inline;
    margin-right: 5px;
}

.breadcrumb li span {
    margin: 0 5px;
}
</style>