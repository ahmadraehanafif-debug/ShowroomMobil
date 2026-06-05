/**
 * Format Price Helper
 * Memformat harga dengan pemisah ribuan
 */

// Format number dengan pemisah ribuan
function formatPrice(num) {
    if (!num) return '';
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Parse harga dari format string ke number
function parsePrice(str) {
    if (!str) return 0;

    let value = str.toString().trim();
    value = value.replace(/(\.00|,00)$/, '');
    value = value.replace(/[^0-9]/g, '');

    return parseInt(value, 10) || 0;
}

// Event listener untuk auto-format input harga
document.addEventListener('DOMContentLoaded', function() {
    const priceInputs = document.querySelectorAll('input[name="price"], input.price-input, .format-price');
    
    priceInputs.forEach(input => {
        // Format saat blur (hilang fokus)
        input.addEventListener('blur', function() {
            if (this.value) {
                const numValue = parsePrice(this.value);
                if (numValue > 0) {
                    this.value = formatPrice(numValue);
                    this.dataset.rawValue = numValue;
                }
            }
        });

        // Format saat focus (mendapat fokus) - tampilkan raw value
        input.addEventListener('focus', function() {
            if (this.value) {
                const numValue = parsePrice(this.value);
                this.value = numValue || '';
            }
        });

        // Format saat typing (real-time)
        input.addEventListener('input', function() {
            if (this.value) {
                // Ambil hanya angka
                const numValue = parsePrice(this.value);
                
                // Store raw value di data attribute
                this.dataset.rawValue = numValue;
            }
        });

        // Format saat page load jika ada initial value
        if (input.value) {
            const numValue = parsePrice(input.value);
            if (numValue > 0) {
                input.value = formatPrice(numValue);
                input.dataset.rawValue = numValue;
            }
        }
    });

    // Override form submission untuk kirim nilai raw (tanpa titik)
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const priceInputsInForm = this.querySelectorAll('input[name="price"], input.price-input, .format-price');
            priceInputsInForm.forEach(input => {
                if (input.value) {
                    // Ubah nilai menjadi raw number sebelum submit
                    const numValue = parsePrice(input.value);
                    input.value = numValue > 0 ? numValue : '';
                }
            });
        });
    });
});

// Export untuk digunakan di module lain
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { formatPrice, parsePrice };
}
