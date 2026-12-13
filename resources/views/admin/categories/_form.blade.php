<x-form.field name="name" label="Nama kategori" :value="$category->name" required />
<div class="mb-6">
    <label for="description" class="mb-1 block font-semibold">Deskripsi (opsional)</label>
    <textarea id="description" name="description" rows="3" class="block w-full rounded-lg border border-garis bg-white px-3 py-2">{{ old('description', $category->description) }}</textarea>
</div>
