<div class="slider-main-wrapper">
            <div class="wrapper">
                <i id="left" class="fa-solid fa-angle-left"></i>
                <ul class="carousel">
                    <?php foreach ( $testimonials as $index => $testimonial ) : ?>
                        <li class="card">
                            <div class="img">
                                <img src="<?php echo esc_url( $testimonial['testimonial_image']['url'] ); ?>" alt="<?php echo esc_attr( $testimonial['testimonial_name'] ); ?>" draggable="false">
                            </div>
                            <h2><?php echo esc_html( $testimonial['testimonial_name'] ); ?></h2>
                            <span><?php echo esc_html( $testimonial['testimonial_location'] ); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <i id="right" class="fa-solid fa-angle-right"></i>
            </div>
        </div>
        <script>
            // Add your JavaScript code here (use the same JS logic as provided)
            const wrapper = document.querySelector(".wrapper");
            const carousel = document.querySelector(".carousel");
            const firstCardWidth = carousel.querySelector(".card").offsetWidth;
            const arrowBtns = document.querySelectorAll(".wrapper i");
            const carouselChildrens = [...carousel.children];

            let isDragging = false,
                isAutoPlay = true,
                startX,
                startScrollLeft,
                timeoutId;

            let cardPerView = Math.round(carousel.offsetWidth / firstCardWidth);

            carouselChildrens
                .slice(-cardPerView)
                .reverse()
                .forEach((card) => {
                    carousel.insertAdjacentHTML("afterbegin", card.outerHTML);
                });

            carouselChildrens.slice(0, cardPerView).forEach((card) => {
                carousel.insertAdjacentHTML("beforeend", card.outerHTML);
            });

            carousel.classList.add("no-transition");
            carousel.scrollLeft = carousel.offsetWidth;
            carousel.classList.remove("no-transition");

            arrowBtns.forEach((btn) => {
                btn.addEventListener("click", () => {
                    carousel.scrollLeft += btn.id === "left" ? -firstCardWidth : firstCardWidth;
                });
            });

            const dragStart = (e) => {
                isDragging = true;
                carousel.classList.add("dragging");
                startX = e.pageX;
                startScrollLeft = carousel.scrollLeft;
            };

            const dragging = (e) => {
                if (!isDragging) return;
                carousel.scrollLeft = startScrollLeft - (e.pageX - startX);
            };

            const dragStop = () => {
                isDragging = false;
                carousel.classList.remove("dragging");
            };

            const infiniteScroll = () => {
                if (carousel.scrollLeft === 0) {
                    carousel.classList.add("no-transition");
                    carousel.scrollLeft = carousel.scrollWidth - 2 * carousel.offsetWidth;
                    carousel.classList.remove("no-transition");
                } else if (
                    Math.ceil(carousel.scrollLeft) ===
                    carousel.scrollWidth - carousel.offsetWidth
                ) {
                    carousel.classList.add("no-transition");
                    carousel.scrollLeft = carousel.offsetWidth;
                    carousel.classList.remove("no-transition");
                }

                clearTimeout(timeoutId);
                if (!wrapper.matches(":hover")) autoPlay();
            };

            const autoPlay = () => {
                if (window.innerWidth < 800 || !isAutoPlay) return;
                timeoutId = setTimeout(() => (carousel.scrollLeft += firstCardWidth), 2500);
            };
            autoPlay();

            carousel.addEventListener("mousedown", dragStart);
            carousel.addEventListener("mousemove", dragging);
            document.addEventListener("mouseup", dragStop);
            carousel.addEventListener("scroll", infiniteScroll);
            wrapper.addEventListener("mouseenter", () => clearTimeout(timeoutId));
            wrapper.addEventListener("mouseleave", autoPlay);
        </script>