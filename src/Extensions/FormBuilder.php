<?php

namespace MrJohnMain\Nina\Extensions;

class FormBuilder extends \MrJohnMain\Html\FormBuilder
{
    public function selectRangeWithInterval($name, $start, $end, $interval, $default = null, $attributes = [])
    {
        if (!$interval)
            return $this->selectRange($name, $start, $end, $default, $attributes);

        $items = [];
        $start_value = $start;
        $end_value = $end;

        if ($interval < 0) {
            $interval *= -1;
        }

        if ($start > $end) {
            if ($interval > 0)
                $interval *= -1;

            $start_value = $end;
            $end_value = $start;
        }

        for ($i = $start_value; $i < $end_value; $i += $interval) {
            $items[$i . ''] = $i;
        }

        $items[$end_value] = $end_value;

        if (!in_array($default, $items)) {
            $items[$default] = $default;
        }

        return $this->select($name, $items, $default, $attributes);
    }
}
