<?php
class Form
{
    private const CSS = 'mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 focus:border-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-200';
    private array $fields = [];

    public function __construct(private string $submit) {}

    public function add(string $name, string $label, string $type = 'text', string $value = '', array $options = []): self
    {
        $attr = 'name="' . $name . '" class="' . self::CSS . '" required';
        if ($type === 'textarea') {
            $input = "<textarea $attr rows=\"8\">" . e($value) . '</textarea>';
        } elseif ($type === 'select') {
            $input = "<select $attr>";
            foreach ($options as $o) {
                $input .= '<option' . ($o === $value ? ' selected' : '') . '>' . e($o) . '</option>';
            }
            $input .= '</select>';
        } else {
            $input = "<input type=\"$type\" $attr maxlength=\"150\" value=\"" . e($value) . '">';
        }
        $this->fields[] = '<label class="block font-medium">' . e($label) . $input . '</label>';
        return $this;
    }

    public function render(): string
    {
        return '<form method="post" class="space-y-4">' . csrfField() . implode('', $this->fields)
            . '<button class="w-full rounded-lg bg-blue-900 px-5 py-2.5 font-semibold text-white hover:bg-blue-800 sm:w-auto">'
            . e($this->submit) . '</button></form>';
    }
}
