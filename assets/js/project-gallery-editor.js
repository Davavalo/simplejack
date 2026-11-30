(() => {
  const panel = document.querySelector(".simplejack-gallery-editor");
  if (!panel || !window.wp?.media?.gallery) {
    return;
  }

  const rows = panel.querySelector(".simplejack-gallery-rows");
  const template = panel.querySelector("template");
  const stored = panel.querySelector('input[type="hidden"]');
  const add = panel.querySelector(".simplejack-add-gallery");
  const thumbnails = JSON.parse(panel.dataset.thumbnails);
  const galleries = new Map();

  function saveRows() {
    const order = Array.from(rows.children);
    stored.value = JSON.stringify(order.map((row, index) => {
      row.querySelector('[data-gallery-move="-1"]').disabled = index === 0;
      row.querySelector('[data-gallery-move="1"]').disabled = index === order.length - 1;
      return galleries.get(row);
    }));
  }

  function showImages(row, gallery) {
    const previews = gallery.images.filter((id) => thumbnails[id]).map((id) => {
      const image = document.createElement("img");
      image.src = thumbnails[id];
      image.alt = "";
      return image;
    });
    row.querySelector(".simplejack-gallery-thumbnails").replaceChildren(...previews);
  }

  function addRow(gallery) {
    const row = template.content.firstElementChild.cloneNode(true);
    const title = row.querySelector("[data-gallery-title]");
    const columns = row.querySelector("[data-gallery-columns]");
    const media = row.querySelector("[data-gallery-media]");
    const chooseLabel = media.textContent;

    function updateImagePreviews() {
      showImages(row, gallery);
      media.textContent = gallery.images.length ? media.dataset.editLabel : chooseLabel;
    }

    galleries.set(row, gallery);
    title.value = gallery.title;
    columns.value = gallery.columns;
    updateImagePreviews();
    rows.append(row);

    title.addEventListener("input", () => {
      gallery.title = title.value;
      saveRows();
    });
    columns.addEventListener("change", () => {
      gallery.columns = Number(columns.value);
      saveRows();
    });

    media.addEventListener("click", () => {
      const editing = gallery.images.length > 0;
      const frame = editing
        ? wp.media.gallery.edit(`[gallery ids="${gallery.images.join(",")}"]`)
        : wp.media({ frame: "post", state: "gallery", multiple: true }).open();

      if (!editing) {
        frame.content.mode("browse");
      }

      frame.$el.addClass("simplejack-gallery-media-frame");
      frame.once("close", () => {
        media.focus();

        // WordPress fires the gallery update immediately after closing the frame.
        queueMicrotask(() => {
          if (wp.media.gallery.frame === frame) {
            wp.media.gallery.frame = null;
          }
          frame.detach();
          frame.dispose();
        });
      });
      frame.state("gallery-edit").on("update", (selection) => {
        gallery.images = selection.models.map((image) => {
          const id = Number(image.id);
          thumbnails[id] = image.get("sizes")?.thumbnail?.url || image.get("url");
          return id;
        });
        updateImagePreviews();
        saveRows();
      });
    });

    row.addEventListener("click", (event) => {
      const button = event.target.closest("button");
      if (!button) {
        return;
      }

      if (button.hasAttribute("data-gallery-remove")) {
        const neighbor = row.nextElementSibling || row.previousElementSibling;
        row.remove();
        galleries.delete(row);
        saveRows();
        (neighbor?.querySelector("[data-gallery-title]") || add).focus();
      } else if (button.dataset.galleryMove) {
        const up = button.dataset.galleryMove === "-1";
        const neighbor = up ? row.previousElementSibling : row.nextElementSibling;

        if (neighbor) {
          neighbor[up ? "before" : "after"](row);
          saveRows();
          (button.disabled ? row.querySelector(`[data-gallery-move="${up ? 1 : -1}"]`) : button).focus();
        }
      }
    });

    return title;
  }

  JSON.parse(stored.value).forEach(addRow);
  add.addEventListener("click", () => {
    addRow({ title: "", columns: 1, images: [] }).focus();
    saveRows();
  });

  saveRows();
  stored.disabled = false;
  add.hidden = false;
})();
