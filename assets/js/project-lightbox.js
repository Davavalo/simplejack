(() => {
  const project = document.querySelector(".project");
  const viewer = project?.querySelector(".project-lightbox");

  if (!viewer || typeof viewer.showModal !== "function") {
    return;
  }

  const fullImage = viewer.querySelector("img");
  const caption = viewer.querySelector(".project-lightbox__caption");
  const close = viewer.querySelector(".project-lightbox__close");
  const previous = viewer.querySelector(".project-lightbox__prev");
  const next = viewer.querySelector(".project-lightbox__next");
  const images = [];
  let index = 0;
  let opener;

  function showImage() {
    const { image, trigger, description } = images[index];
    fullImage.alt = image.alt;
    fullImage.src = trigger.href || image.currentSrc || image.src;
    caption.textContent = description;
    caption.hidden = !description;
  }

  function step(direction) {
    index = (index + direction + images.length) % images.length;
    showImage();
  }

  for (const image of project.querySelectorAll(
    "[data-project-image] img, .project__article img",
  )) {
    if (image.closest(".wp-lightbox-container, button, .wp-block-site-logo")) {
      continue;
    }

    let trigger = image.closest("a");
    if (trigger && !trigger.hasAttribute("href")) {
      continue;
    }

    if (trigger && !trigger.hasAttribute("data-project-image")) {
      const path = new URL(trigger.href).pathname;
      if (trigger.target || trigger.hasAttribute("download") ||
          !/\.(avif|gif|jpe?g|png|svg|webp)$/i.test(path)) {
        continue;
      }
    }

    const description = image.closest("figure, .wp-caption, .gallery-item")
      ?.querySelector("figcaption, .wp-caption-text, .gallery-caption")?.textContent.trim() || "";

    if (!trigger) {
      trigger = document.createElement("button");
      trigger.type = "button";
      trigger.setAttribute("aria-label", image.alt
        ? `${viewer.dataset.enlarge}: ${image.alt}`
        : viewer.dataset.enlarge);
      image.before(trigger);
      trigger.append(image);
    }

    const position = images.length;
    images.push({ image, trigger, description });
    trigger.classList.add("project-image-trigger");
    trigger.setAttribute("aria-haspopup", "dialog");
    trigger.addEventListener("click", (event) => {
      if (event.defaultPrevented || event.metaKey || event.ctrlKey ||
          event.shiftKey || event.altKey) {
        return;
      }

      event.preventDefault();
      opener = trigger;
      index = position;
      showImage();
      viewer.showModal();
    });
  }

  if (!images.length) {
    return;
  }

  viewer.hidden = false;
  previous.hidden = next.hidden = images.length === 1;

  previous.addEventListener("click", () => step(-1));
  next.addEventListener("click", () => step(1));
  close.addEventListener("click", () => viewer.close());
  viewer.addEventListener("click", (event) => {
    if (event.target === viewer) {
      viewer.close();
    }
  });
  viewer.addEventListener("keydown", (event) => {
    if (images.length < 2) {
      return;
    }

    if (event.key === "ArrowLeft" || event.key === "ArrowRight") {
      event.preventDefault();
      step(event.key === "ArrowLeft" ? -1 : 1);
    }
  });
  viewer.addEventListener("close", () => opener?.focus());
})();
