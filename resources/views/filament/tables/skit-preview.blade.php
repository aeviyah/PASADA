<div style="width:120px;padding:4px 0">
    <x-pasada.skit :config="$getRecord()->config ?? []" :lights="true" :label="'Skit '.($getRecord()->trolley?->code ?? '')" />
</div>
