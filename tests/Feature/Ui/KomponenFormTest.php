<?php

namespace Tests\Feature\Ui;

use Tests\TestCase;

class KomponenFormTest extends TestCase
{
    public function test_select_error_terhubung_aria(): void
    {
        $this->withViewErrors(['unit' => 'Satuan wajib dipilih.'])
            ->blade('<x-form.select name="unit" label="Satuan" :options="[\'kg\' => \'Kilogram\']" />')
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('aria-describedby="unit-error"', false)
            ->assertSee('id="unit-error"', false)
            ->assertSee('Satuan wajib dipilih.');
    }

    public function test_field_hint_dan_error_digabung(): void
    {
        $this->withViewErrors(['title' => 'Nama wajib diisi.'])
            ->blade('<x-form.field name="title" label="Nama" hint="Mis. bahan tas jeans" />')
            ->assertSee('aria-describedby="title-hint title-error"', false)
            ->assertSee('id="title-hint"', false)
            ->assertSee('Mis. bahan tas jeans');
    }

    public function test_textarea_memakai_old_value(): void
    {
        session()->put('_old_input', ['note' => 'Tolong dikirim minggu ini']);
        request()->setLaravelSession(session()->driver());

        $this->withViewErrors([])->blade('<x-form.textarea name="note" label="Catatan" />')
            ->assertSee('Tolong dikirim minggu ini')
            ->assertSee('<textarea', false);
    }

    public function test_checkbox_tercentang(): void
    {
        $this->withViewErrors([])->blade('<x-form.checkbox name="uniform_color" label="Warna seragam" :checked="true" />')
            ->assertSee('name="uniform_color"', false)
            ->assertSee('checked', false)
            ->assertSee('Warna seragam');
    }

    public function test_id_aman_untuk_nama_array(): void
    {
        $this->withViewErrors([])->blade('<x-form.field name="photos[]" label="Foto" type="file" />')
            ->assertSee('id="photos"', false)
            ->assertSee('name="photos[]"', false);
    }

    public function test_field_dengan_awalan_dan_akhiran(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form.field name="price" label="Harga" awalan="Rp" akhiran="per kg" />')
            ->assertSee('Rp')
            ->assertSee('data-akhiran', false)
            ->assertSee('per kg');
    }

    public function test_sakelar_memakai_role_switch(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form.sakelar name="color_required" label="Wajib" :checked="true" />')
            ->assertSee('role="switch"', false)
            ->assertSee('name="color_required" value="1" checked', false);
    }
}
