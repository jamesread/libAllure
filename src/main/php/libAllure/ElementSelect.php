<?php

namespace libAllure;

class ElementSelect extends Element
{
    public $options = array();
    public $multiple = false;
    private $size = null;

    public function addOption($value, $key = null)
    {
        if ($key === null) {
            $this->options[$value] = $value;
        } else {
            $this->options[$key] = $value;
        }
    }

    public function addOptions($options)
    {
        foreach ($options as $value => $caption) {
            $this->addOption($caption, $value);
        }
    }

    public function getValue()
    {
        if ($this->value == '') {
            return null;
        }

        return $this->value;
    }

    public function render()
    {
        $strOptions = '';

        foreach ($this->options as $key => $val) {
            if ($key === null) {
                $key = $val;
            }

            $sel = $this->isOptionSelected($key) ? 'selected = "selected"' : '';

            $strOptions .= sprintf('<option value = "%s" %s>%s</option>', $key, $sel, $val);
        }

        if (!empty($this->onChange)) {
            $onChange = ' onchange = "' . $this->onChange . '()" ';
        } else {
            $onChange = '';
        }

        if ($this->size != null) {
            $size = 'size = "' . $this->size . '"';
        } else {
            $size = null;
        }

        $suggestedValues = array();
        foreach ($this->suggestedValues as $suggestedValue => $caption) {
            if (strpos($suggestedValue, 'jpg') !== false) {
                $caption = '<img class = "suggestedValue" src = "' . $suggestedValue . '" />';
                $suggestedValue = basename($suggestedValue);
            }

            $suggestedValues[] = '<span class = "dummyLink" onclick = "document.getElementById(\'' . $this->name . '\').value = \'' . $suggestedValue . '\'">' . $caption . '</span>';
        }
        $suggestedValues = implode($suggestedValues);
        if (!empty($suggestedValues)) {
            $suggestedValues = '<p class = "suggestedValueContainer">' . $suggestedValues . '</p>';
        }

        $htmlName = $this->name;

        $multiple = '';

        if ($this->multiple) {
            $multiple = 'multiple';
            $htmlName .= '[]';
        }

        return sprintf('<select id = "%s" %s %s %s name = "%s">%s</select>' . $suggestedValues . '', $htmlName, $onChange, $size, $multiple, $htmlName, $strOptions);
    }

    /**
     * Option keys are PHP array keys, so numeric keys are stored as ints, while values arrive as
     * strings (from $_POST) or as ints/null (from a database). Compare as strings so that, for
     * example, "3" selects option 3 and null selects the "" option.
     */
    private function isOptionSelected($key): bool
    {
        if (is_array($this->value)) {
            return in_array((string) $key, array_map('strval', $this->value), true);
        }

        return (string) $key === (string) $this->value;
    }

    public function setSize($count)
    {
        if (is_int($count) && $count > 0) {
            $this->size = $count;
        }
    }

    public function jsonSerialize(): mixed
    {
        return array_merge(parent::jsonSerialize(), array(
            'options' => $this->options,
        ));
    }
}
