document.addEventListener("DOMContentLoaded", () => {
    const id = (x) => document.getElementById(x),
        zoom = id("zoom71"),
        modal = id("modal71");
    if (zoom) {
        for (const button of id("rail71").querySelectorAll("button"))
            button.onclick = () => {
                zoom.querySelector("img").src = button.querySelector("img").src;
                for (const other of button.parentNode.children)
                    other.setAttribute(
                        "aria-pressed",
                        String(button === other),
                    );
            };
        zoom.onclick = () => {
            const pic = zoom.firstElementChild.cloneNode(true);
            if (pic.classList.contains("swatches"))
                pic.classList.add("large71");
            id("content71").replaceChildren(
                pic,
                zoom.querySelector("b").cloneNode(true),
            );
            modal.showModal();
        };
        id("close71").onclick = () => modal.close();
        modal.onclick = (e) => {
            if (e.target === modal) modal.close();
        };
        return;
    }
    const upload = id("upload71");
    if (!upload) return;
    const picker = id("file71"),
        drop = id("drop71"),
        error = id("error71"),
        send = id("send71");
    const saved = JSON.parse(upload.dataset.photos),
        slots = Array.from({ length: 3 }, (_, i) =>
            saved[i] ? { url: saved[i] } : null,
        );
    let target = -1,
        busy = false;
    function illustration() {
        const choices = [...document.querySelectorAll("#choices button")];
        const selected = [
            ...document.querySelectorAll(
                '#saved-fabrics input[name="fabrics[]"]',
            ),
        ].map((i) => i.value);
        const sources = [
            ...new Set(
                selected.map(
                    (name) =>
                        choices
                            .find((b) => b.textContent.trim() === name)
                            ?.querySelector("img")?.src ||
                        "/images/dashboard/perca.webp",
                ),
            ),
        ];
        if (!sources.length) sources.push("/images/dashboard/gulung.webp");
        const cols = Math.ceil(Math.sqrt(sources.length));
        return (
            '<div class="swatches" style="--cols:' +
            cols +
            ";--rows:" +
            Math.ceil(sources.length / cols) +
            '">' +
            sources
                .map(
                    (url, i) =>
                        '<img class="' +
                        (/(perca|gulung)\.webp/.test(url) ? "folded" : "") +
                        '" style="grid-column:span ' +
                        (i === sources.length - 1
                            ? 1 + ((cols - (sources.length % cols)) % cols)
                            : 1) +
                        '" src="' +
                        url +
                        '" alt="Ilustrasi kain">',
                )
                .join("") +
            "</div>"
        );
    }
    function render() {
        const items = slots.filter(Boolean);
        id("counter").textContent = items.length + " / 3 foto";
        drop.hidden = items.length === 3;
        const image = (item) =>
            '<img alt="Foto referensi" src="' + item.url + '">';
        id("cover71").innerHTML = items.length
            ? image(items[0]) + '<b class="tag71 real71">Foto referensi</b>'
            : illustration() + '<b class="tag71">Ilustrasi kain</b>';
        id("review71").innerHTML =
            "<strong>Foto referensi</strong><div>" +
            (items.length
                ? items.map(image).join("")
                : "Tanpa unggahan · Ilustrasi kain akan ditampilkan") +
            "</div>";
        send.replaceChildren();
        id("thumb71").replaceChildren();
        slots.forEach((item, i) => {
            if (item) {
                const card = document.createElement("div");
                card.innerHTML =
                    image(item) +
                    '<button type="button" data-del aria-label="Hapus foto ' +
                    (i + 1) +
                    '">×</button><button type="button">Ganti</button>';
                card.querySelector("[data-del]").onclick = () => {
                    if (!busy) {
                        clear(i);
                        error.textContent = "";
                        render();
                    }
                };
                card.lastChild.onclick = () => pick(i);
                id("thumb71").append(card);
            }
            const input = document.createElement("input");
            if (item?.file) {
                const transfer = new DataTransfer();
                transfer.items.add(item.file);
                input.type = "file";
                input.name = "photos[" + i + "]";
                input.files = transfer.files;
            } else if (!item && saved[i]) {
                input.type = "hidden";
                input.name = "remove_photos[]";
                input.value = i;
            } else return;
            send.append(input);
        });
    }
    function clear(i) {
        if (slots[i]?.file) URL.revokeObjectURL(slots[i].url);
        slots[i] = null;
    }
    function pick(i) {
        if (busy) return;
        target = i;
        picker.multiple = i < 0;
        picker.click();
    }
    id("pick71").onclick = () => pick(-1);
    picker.onchange = () => read([...picker.files], target);
    drop.ondragover = (e) => {
        e.preventDefault();
        drop.classList.add("over");
    };
    drop.ondragleave = () => drop.classList.remove("over");
    drop.ondrop = (e) => {
        e.preventDefault();
        drop.ondragleave();
        read([...e.dataTransfer.files], -1);
    };
    // Jaga ukuran multipart di bawah batas Vercel untuk tiga unggahan besar.
    async function shrink(item) {
        const img = new Image();
        img.src = item.url;
        await img.decode();
        const canvas = document.createElement("canvas");
        const scale = Math.min(1, 1600 / Math.max(img.width, img.height));
        canvas.width = Math.max(1, Math.round(img.width * scale));
        canvas.height = Math.max(1, Math.round(img.height * scale));
        canvas
            .getContext("2d")
            .drawImage(img, 0, 0, canvas.width, canvas.height);
        const blob = await new Promise((resolve) =>
            canvas.toBlob(resolve, "image/webp", 0.8),
        );
        if (blob && blob.size < item.file.size)
            item.file = new File([blob], "referensi.webp", { type: blob.type });
    }
    async function read(files, index) {
        if (busy) return;
        busy = true;
        error.textContent = "";
        try {
            for (const file of files) {
                const i = index < 0 ? slots.indexOf(null) : index;
                if (i < 0) throw Error("Maksimal 3 foto.");
                if (
                    !["image/jpeg", "image/png", "image/webp"].includes(
                        file.type,
                    ) ||
                    file.size > 2097152
                )
                    throw Error(
                        "Gunakan JPG, PNG, atau WebP maksimal 2 MB per foto.",
                    );
                const url = URL.createObjectURL(file),
                    img = new Image();
                img.src = url;
                try {
                    await img.decode();
                } catch {
                    URL.revokeObjectURL(url);
                    throw Error("Gambar tidak dapat dibuka.");
                }
                clear(i);
                slots[i] = { url, file };
            }
            if (total() > 4200000)
                for (const item of slots) if (item?.file) await shrink(item);
        } catch (e) {
            error.textContent = e.message;
        } finally {
            picker.value = "";
            busy = false;
            render();
            if (total() > 4200000)
                error.textContent =
                    "Pilih foto yang lebih kecil agar total tidak melebihi 4 MB.";
        }
    }
    function total() {
        return slots.reduce((n, item) => n + (item?.file?.size || 0), 0);
    }
    upload.closest("form").addEventListener(
        "submit",
        (e) => {
            if (busy || total() > 4200000) {
                e.preventDefault();
                e.stopImmediatePropagation();
                document.querySelector('[data-tujuan="1"]').click();
                error.textContent = busy
                    ? "Tunggu sampai foto siap."
                    : "Kurangi ukuran foto hingga total di bawah 4 MB.";
            }
        },
        true,
    );
    new MutationObserver(render).observe(id("saved-fabrics"), {
        childList: true,
    });
    render();
    if (location.hash === "#upload71" || upload.querySelector("[role=alert]:not(#error71)"))
        document.querySelector('[data-tujuan="1"]').click();
});
