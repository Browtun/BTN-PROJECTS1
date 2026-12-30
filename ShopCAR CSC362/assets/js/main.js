// assets/js/main.js
document.addEventListener('DOMContentLoaded', function() {
    // Mobile Menu Toggle
    const menuToggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('nav');

    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            nav.classList.toggle('active');
        });
    }

    // Testimonial Slider (Simple Implementation)
    const testimonialSlider = document.querySelector('.testimonial-slider');
    if (testimonialSlider) {
        let currentSlide = 0;
        const testimonials = [
            {
                text: "รถ Honda สวยและน่าเชื่อถือมาก คุณภาพเยี่ยม",
                author: "คุณสมชาย แสนดี"
            },
            {
                text: "บริการดีมาก พนักงานใส่ใจ ประทับใจทุกครั้ง",
                author: "คุณวิไล ใจดี"
            }
        ];

        function updateTestimonial() {
            const testimonial = testimonials[currentSlide];
            testimonialSlider.innerHTML = `
                <div class="testimonial-card">
                    <p>"${testimonial.text}"</p>
                    <span>- ${testimonial.author}</span>
                </div>
            `;
        }

        // Auto-rotate testimonials every 5 seconds
        setInterval(() => {
            currentSlide = (currentSlide + 1) % testimonials.length;
            updateTestimonial();
        }, 5000);
    }

    // Simple Form Validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            let valid = true;
            const inputs = form.querySelectorAll('input, textarea');
            
            inputs.forEach(input => {
                if (input.hasAttribute('required') && !input.value.trim()) {
                    valid = false;
                    input.classList.add('error');
                } else {
                    input.classList.remove('error');
                }
            });

            if (!valid) {
                e.preventDefault();
                alert('กรุณากรอกข้อมูลให้ครบถ้วน');
            }
        });
    });
});