 <!-- Selected Works -->
 <section class="works" id="works">
     <div class="works__head">
         <div>
             <span class="label"> <b>(02)</b>Selected work </span>

             <h2 class="works__title">
                 Selected <span class="serif">works</span>
             </h2>
         </div>

         <div>
             <p class="works__intro">
                 Four recent projects — rooms, records and machines — each
                 built around one sound worth keeping.
             </p>

             <div class="works__ctrl">
                 <span class="works__count">
                     <span data-current>01</span> / 04
                 </span>

                 <span class="works__bar">
                     <i data-bar></i>
                 </span>

                 <span class="works__arrows">
                     <button
                         type="button"
                         data-prev
                         aria-label="Previous project">
                         ←
                     </button>
                     <button type="button" data-next aria-label="Next project">
                         →
                     </button>
                 </span>
             </div>
         </div>
     </div>

     <div class="swiper project-swiper">
         <div class="swiper-wrapper" data-track>
             <!-- Project 1: Tidewell -->
             <div class="swiper-slide">
                 <a class="card" href="#/work/tidewell" data-link data-cursor>
                     <div class="card__media">
                         <div class="card__parallax">
                             <div class="card__art">
                                 <img
                                     src="<?php echo get_template_directory_uri(); ?>/assets/images/projects/tidewell.jpg"
                                     alt="Tidewell project" />
                             </div>
                         </div>
                         <div class="card__shade"></div>
                         <span class="card__tag">01 / 04</span>
                     </div>

                     <div class="card__info">
                         <div class="card__name">
                             <span>Tidewell</span>
                             <span>Tidewell</span>
                         </div>
                         <div class="card__meta">
                             <span>Installation</span>
                             <span>2026</span>
                         </div>
                     </div>
                 </a>
             </div>

             <!-- Project 2: Low Orchard -->
             <div class="swiper-slide">
                 <a
                     class="card"
                     href="#/work/low-orchard"
                     data-link
                     data-cursor>
                     <div class="card__media">
                         <div class="card__parallax">
                             <div class="card__art">
                                 <img
                                     src="<?php echo get_template_directory_uri(); ?>/assets/images/projects/low-orchard.jpg"
                                     alt="Low Orchard project" />
                             </div>
                         </div>
                         <div class="card__shade"></div>
                         <span class="card__tag">02 / 04</span>
                     </div>

                     <div class="card__info">
                         <div class="card__name">
                             <span>Low Orchard</span>
                             <span>Low Orchard</span>
                         </div>
                         <div class="card__meta">
                             <span>Album Identity</span>
                             <span>2025</span>
                         </div>
                     </div>
                 </a>
             </div>

             <!-- Project 3: Quiet Engine -->
             <div class="swiper-slide">
                 <a
                     class="card"
                     href="#/work/quiet-engine"
                     data-link
                     data-cursor>
                     <div class="card__media">
                         <div class="card__parallax">
                             <div class="card__art">
                                 <img
                                     src="<?php echo get_template_directory_uri(); ?>/assets/images/projects/quiet-engine.jpg"
                                     alt="Quiet Engine project" />
                             </div>
                         </div>
                         <div class="card__shade"></div>
                         <span class="card__tag">03 / 04</span>
                     </div>

                     <div class="card__info">
                         <div class="card__name">
                             <span>Quiet Engine</span>
                             <span>Quiet Engine</span>
                         </div>
                         <div class="card__meta">
                             <span>Product Sound</span>
                             <span>2025</span>
                         </div>
                     </div>
                 </a>
             </div>

             <!-- Project 4: Saltmarsh -->
             <div class="swiper-slide">
                 <a class="card" href="#/work/saltmarsh" data-link data-cursor>
                     <div class="card__media">
                         <div class="card__parallax">
                             <div class="card__art">
                                 <img
                                     src="<?php echo get_template_directory_uri(); ?>/assets/images/projects/saltmarsh.jpg"
                                     alt="Saltmarsh project" />
                             </div>
                         </div>
                         <div class="card__shade"></div>
                         <span class="card__tag">04 / 04</span>
                     </div>

                     <div class="card__info">
                         <div class="card__name">
                             <span>Saltmarsh</span>
                             <span>Saltmarsh</span>
                         </div>
                         <div class="card__meta">
                             <span>Exhibition</span>
                             <span>2024</span>
                         </div>
                     </div>
                 </a>
             </div>
         </div>
     </div>
 </section>