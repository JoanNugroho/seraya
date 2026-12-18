(() => {
    const dialog = document.getElementById("wa76");
    if (!dialog || !dialog.showModal || !window.fetch) return;
    const form = dialog.querySelector("form");
    const phone = form.elements.phone;
    const title = dialog.querySelector("h2");
    const prompt = dialog.querySelector("[data-pesan-wa]");
    const error = dialog.querySelector("[role=alert]");
    const buttons = dialog.querySelectorAll("button");
    const initial = title.textContent;
    let complete = false,
        saving = false,
        trigger;

    // Tahan aksi sebelum dialog konfirmasi biasa, termasuk saat berada dalam panel penyedia.
    document.addEventListener(
        "submit",
        (event) => {
            if (complete || !event.target.matches("form[data-perlu-wa]"))
                return;
            event.preventDefault();
            event.stopImmediatePropagation();
            trigger =
                event.submitter || event.target.querySelector("[type=submit]");
            title.textContent = initial;
            error.textContent = "";
            prompt.hidden = false;
            form.hidden = true;
            dialog.showModal();
        },
        true,
    );

    dialog.querySelectorAll("[data-tutup-wa]").forEach((button) => {
        button.onclick = () => dialog.close();
    });
    dialog.oncancel = (event) => {
        if (saving) event.preventDefault();
    };
    dialog.onclose = () => trigger?.focus();
    dialog.querySelector("[data-lengkapi]").onclick = () => {
        prompt.hidden = true;
        form.hidden = false;
        title.textContent = "Profil saya";
        phone.focus();
    };
    phone.oninput = () => {
        error.textContent = "";
        phone.removeAttribute("aria-invalid");
    };
    phone.onblur = () => {
        const match = phone.value
            .trim()
            .replace(/[ ()-]/g, "")
            .match(/^(?:0|\+?62)?(8[1-9][0-9]{7,10})$/);
        if (match) phone.value = match[1];
    };
    form.onsubmit = async (event) => {
        event.preventDefault();
        if (saving) return;
        saving = true;
        phone.readOnly = true;
        buttons.forEach((button) => (button.disabled = true));
        error.textContent = "";
        try {
            const response = await fetch(form.action, {
                method: "POST",
                body: new FormData(form),
                headers: { Accept: "application/json" },
            });
            if (response.status === 422) {
                const data = await response.json();
                error.textContent = data.errors.phone[0];
                phone.setAttribute("aria-invalid", "true");
                return;
            }
            if (response.status !== 204) throw new Error();
            complete = true;
            dialog.close();
            const notice = document.createElement("p");
            notice.className = "tersimpan76";
            notice.setAttribute("role", "status");
            notice.textContent =
                "Nomor tersimpan. Tekan lagi tombol permintaan untuk melanjutkan.";
            trigger.before(notice);
        } catch {
            error.textContent =
                "Nomor belum tersimpan. Coba lagi atau muat ulang halaman.";
        } finally {
            saving = false;
            phone.readOnly = false;
            buttons.forEach((button) => (button.disabled = false));
            if (!complete) phone.focus();
        }
    };
})();
