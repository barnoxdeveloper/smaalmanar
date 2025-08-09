<!-- FOOTER -->
     <footer id="footer">
          <div class="container">
               <div class="row">

                    <div class="col-md-4 col-sm-6">
                         <div class="footer-info">
                              <div class="section-title">
                                   <h2>Alamat</h2>
                              </div>
                              <address>
                                   <p> <a href="https://goo.gl/maps/gpxZRSEnmT3s76hm8" target="_blank">SMA AL-MANAR CIBARUSAH,<br> Jl. Serang Cibarusah No. 10 <br> Cibarusah Kota, Kab. Bekasi 17340 </a></p>
                              </address>

                              <ul class="social-icon">
                                   <li><a href="https://www.facebook.com/smaalmanarofficial" class="fa fa-facebook-square" attr="facebook icon"></a></li>
                                   <li><a href="whatsapp://send?text=Hello&phone=+6285777492929" class="fa fa-whatsapp"></a></li>
                                   <li><a href="https://www.instagram.com/sma_almanar_official/" class="fa fa-instagram"></a></li>
                              </ul>

                              <div class="copyright-text"> 
                                   <p>Copyright &copy; <a href="mailto:barnoxdev@gmail.com"> BarnoxDev </a></p>
                                   <p>Design: <a rel="nofollow" href="http://templatemo.com" title="html5 templates" target="_parent">Template Mo</a></p>
                                   <p>Distribution: <a href="https://themewagon.com/">ThemeWagon</a></p>
                                   <p>Modified: <a href="mailto:barnoxdev@gmail.com">BarnoxDev</a></p>
                              </div>
                         </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                         <div class="footer-info">
                              <div class="section-title">
                                   <h2>Contact Info</h2>
                              </div>
                              <address>
                                   <p><a href="tel:085777492929">085777492929</a></p>
                                   <p><a href="mailto:info@smaalmanarcibarusah.sch.id">info@smaalmanarcibarusah.sch.id</a></p>
                              </address>

                              <div class="footer_menu">
                                   <h2>Quick Links</h2>
                                   <ul>
                                        <li><a href="#about">Profil</a></li>
                                        <li><a href="#">E-Learning</a></li>
                                   </ul>
                              </div>
                         </div>
                    </div>

                    <div class="col-md-4 col-sm-12">
                         <div class="footer-info newsletter-form">
                              <div class="section-title">
                                   <h2>Kritik dan Saran</h2>
                              </div>
                              <div>
                                   <div class="form-group">
                                        <form action="{{ url('/send-email') }}" method="POST">
                                             @csrf
                                             <input type="hidden" value="info@smaalmanarcibarusah.sch.id" name="penerima" readonly="">
                                             <input type="email" class="form-control" placeholder="Email" name="email" id="email" required="">
                                             <textarea class="form-control" placeholder="Kritik dan Saran" name="saran" id="kritik" rows="5" required=""></textarea>
                                             
                                             <input type="submit" class="form-control" name="submit" id="form-submit" value="Send me">
                                        </form>
                                        <!-- <span><sup>*</sup> Please note - we do not spam your email.</span> -->
                                   </div>
                              </div>
                         </div>
                    </div>
                    
               </div>
          </div>
     </footer>
