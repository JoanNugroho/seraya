<x-form.field name="name" label="Nama kategori" :value="$category->name" required
    hint="Nama yang dilihat penyedia dan pengrajin, misalnya Jeans/Denim atau Kanvas." />
<x-form.textarea name="description" label="Deskripsi (opsional)" :value="$category->description" rows="3"
    hint="Satu kalimat pembeda kalau namanya mirip kategori lain." />
