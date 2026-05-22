/**
 * ImageZoom Component
 * Allows images to be clicked and viewed in a fullscreen modal.
 */
export default class ImageZoom {
    constructor(options = {}) {
        this.selector = options.selector || '.zoomable-image';
        this.modal = null;
        this.modalImg = null;
        this.closeBtn = null;
        this.init();
    }

    init() {
        this.createModal();
        this.setupEventListeners();
    }

    createModal() {
        // Create modal overlay
        this.modal = document.createElement('div');
        this.modal.id = 'image-zoom-modal';
        this.modal.className = 'image-modal';
        this.modal.style.display = 'none';
        this.modal.style.position = 'fixed';
        this.modal.style.top = '0';
        this.modal.style.left = '0';
        this.modal.style.width = '100%';
        this.modal.style.height = '100%';
        this.modal.style.backgroundColor = 'rgba(0,0,0,0.9)';
        this.modal.style.zIndex = '1000';
        this.modal.style.justifyContent = 'center';
        this.modal.style.alignItems = 'center';
        this.modal.style.cursor = 'pointer';

        // Create close button
        this.closeBtn = document.createElement('span');
        this.closeBtn.className = 'modal-close';
        this.closeBtn.innerHTML = '&times;';
        this.closeBtn.style.position = 'absolute';
        this.closeBtn.style.top = '20px';
        this.closeBtn.style.right = '30px';
        this.closeBtn.style.color = 'white';
        this.closeBtn.style.fontSize = '40px';
        this.closeBtn.style.cursor = 'pointer';
        this.closeBtn.style.fontWeight = 'bold';

        // Create modal image
        this.modalImg = document.createElement('img');
        this.modalImg.id = 'modalImg';
        this.modalImg.style.maxWidth = '90%';
        this.modalImg.style.maxHeight = '90%';
        this.modalImg.style.boxShadow = '0 0 20px rgba(0,0,0,0.5)';

        this.modal.appendChild(this.closeBtn);
        this.modal.appendChild(this.modalImg);
        document.body.appendChild(this.modal);
    }

    setupEventListeners() {
        // Click on images to open modal
        document.addEventListener('click', (e) => {
            if (e.target.matches(this.selector)) {
                this.open(e.target.src);
            }
        });

        // Close modal when clicking overlay or close button
        this.modal.addEventListener('click', (e) => {
            if (e.target === this.modal || e.target === this.closeBtn) {
                this.close();
            }
        });

        // Close modal on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.modal.style.display === 'flex') {
                this.close();
            }
        });
    }

    open(src) {
        this.modalImg.src = src;
        this.modal.style.display = 'flex';
        document.body.style.overflow = 'hidden'; // Prevent scrolling
    }

    close() {
        this.modal.style.display = 'none';
        document.body.style.overflow = 'auto'; // Restore scrolling
    }
}
