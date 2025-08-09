@extends('layout_index')
@section('content')
<!-- HOME -->
     <section id="home">
          <div class="row">
               <div class="owl-carousel owl-theme home-slider">
                    @foreach($slider as $slide)
                    <div class="item item-first" style="background-image: url({{url('assets/slider/'.$slide->image)}}); background-position: center;">
                         <div class="caption">
                              <div class="container">
                                   <div class="col-md-6 col-sm-12">
                                        <h1>{{$slide->title}}</h1>
                                        <h3>{{$slide->deskripsi}}</h3>
                                   </div>
                              </div>
                         </div>
                    </div>
                    @endforeach
               </div>
          </div>
     </section>

     {{-- NOTIF SUCCESS SEND EMAIL --}}
     <div class="container">
          <div class="row">
               <div class="col-xl-12">
                    <div class="text-center mt-5">
                     @if ($message = Session::get('success'))
                       <div class="alert alert-success m-2">
                         <h2>{{ $message }}</h2>
                       </div>
                     @endif
                   </div>
              </div>
         </div>
    </div>


     <!-- FEATURE -->
     <section id="feature">
          <div class="container">
               <div class="row">
                    <div class="col-xl-12">
                         <div class="feature-thumb">
                              <div class="text-center">
                                   <img src="{{url('backend/img/logo-al-manar.png')}}" style="height: 250px;">
                              </div> <hr>
                              <div>
                                   <h3 class="title">SMA AL-MANAR CIBARUSAH</h3>
                                   <p class="text">SMA AL-MANAR CIBARUSAH senantiasa berupaya memenuhi kebutuhan dan harapan masyarakat dibidang pendidikan. Alhamdulillah sambutan dan kepercayaan masyarakat terhadap pendidikan yang kami selenggarakan terus meningkat, dapat dilihat dari grafik pertumbuhan peserta didik baik segi kualitas maupun kuantitas. <br> <br>
                                   SMA AL-MANAR CIBARUSAH selalu berupaya untuk menghasilkan lulusan berkualitas yang mampu melanjutkan ke jenjang pendidikan yang lebih tinggi dan memiliki pengetahuan agama yang luas serta memiliki akidah yang lurus, akhlak mulia. Adapun salah satu kemajuan yang dapat kami tunjukkan adalah telah tersedianya gedung sekolah permanen, sarana olahraga, laboratorium komputer dan didukung oleh guru-guru yang profesional dan proporsional sesuai dengan bidang keahliannya guna mendukung kegiatan belajar mengajar yang lebih optimal.</p> 
                                   <hr>
                              </div>
                              <div class="text-right">
                                   <p><img src="{{url('frontend/images/tanda.png')}}" style="height: 200px; width: 220px;"></p>
                              </div>
                         </div>
                    </div>
               </div>
          </div>
     </section>


     <!-- ABOUT -->
     <section id="about">
          <div class="container">
               <div class="row">
               	<div class="form-group mb-3">
                         <h2 class="text-center">VISI & MISI SMA AL-MANAR CIBARUSAH</h2>
                         <div class="col-md-6 col-sm-12">
                              <div class="about-info">
                                   <figure>
                                        <span><i class="fa fa-eye"></i></span>
                                        <figcaption><br>
                                             <h3>VISI</h3><br><br> 
                                             <ul class="visi">
                                             	<li>Mewujudkan insan Indonesia yang berbudi pekerti luhur, berbudaya, berwawasan lingkungan, unggul dalam prestasi, serta kompetitif dalam dunia global.</li>
                                             </ul>
                                        </figcaption>
                                   </figure>
                              </div>
                         </div>
                         <div class="col-md-6 col-sm-12">
                              <div class="about-info">
                                   <figure>
                                        <span><i class="fa fa-bullseye"></i></span>
                                        <figcaption><br>
                                             <h3>MISI</h3><br><br>
                                             <ol>
                                             	<li>Meningkatkan mutu pendidikan yang mengacu pada nilai IMTAQ dan IPTEK</li> <br>
                                             	<li>Mengoptimalkan seluruh komponen sekolah</li> <br>
                                             	<li>Mengedepankan pendidikan karakter</li> <br>
                                             	<li>Menanamkan kedisiplinan</li> <br>
                                             	<li>Menumbuhkan budaya gemar membaca dengan program literasi yang didukung oleh perpustakan</li>
                                             </ol>
                                        </figcaption>
                                   </figure>
                              </div>
                         </div>

                    </div>
                     <div class="form-group">
                         <div class="col-md-12 col-sm-12 text-center">
                         <hr>
                         <h2 class="mt-5">PROFIL SEKOLAH</h2>
                              <div class="about-info zoom"> 
                              	<img src="{{url('/assets/profile/'.$profile->image)}}" class="img-responsive">
                              </div>
                         </div>
                     </div>
               </div>
          </div>
     </section>


     <!-- TEAM -->
     <section id="team">
          <div class="container">
               <div class="row">
                    <div class="col-md-12 col-sm-12">
                         <div class="section-title">
                              <h2>Guru <small>Guru yang berkompeten Dalam Bidangnya</small></h2>
                         </div>
                    </div>
                    @foreach($guru as $item)
                    <div class="col-md-3 col-sm-6">
                         <div class="team-thumb">
                              <div class="team-image">
                                   <img src="{{url('/assets/guru/'.$item->image)}}" class="img-responsive" style="width: 100%; height: 180px;" alt="">
                              </div>
                              <div class="team-info">
                                   <h3>{{ $item->nama }}</h3>
                                   <span>{{ $item->deskripsi }}</span>
                              </div>
                              <ul class="social-icon text-center">
                                   <li><a href="mailto:{{ $item->email }}" class="fa fa-google"></a></li>
                              </ul>
                         </div>
                    </div>
                    @endforeach
               </div>
          </div>
     </section>


     <!-- Courses -->
     <section id="courses">
          <div class="container">
               <div class="row">
                    <div class="col-md-12 col-sm-12">
                         <div class="section-title">
                              <h2>Kegiatan SMA AL-MANAR <small>Didukung dengan berbagai kegiatan </small></h2>
                         </div>
                         <div class="owl-carousel owl-theme owl-courses">
                         @foreach($kegiatan as $item)
                              <div class="col-md-4 col-sm-4">
                                   <div class="item">
                                        <div class="courses-thumb">
                                             <div class="courses-top">
                                                  <div class="courses-image">
                                                       <img src="{{url('/assets/kegiatan/'.$item->image)}}" class="img-responsive" style="width: 100%; height: 220px;" alt="">
                                                  </div>
                                                  <div class="courses-date">
                                                       <span><i class="fa fa-calendar"></i> {{ $item->created_at }}</span>
                                                  </div>
                                             </div>

                                             <div class="courses-detail">
                                                  <h3><a href="#">{{ $item->nama_kegiatan }}</a></h3>
                                                  <p>{{ $item->deskripsi }}</p>
                                             </div>

                                             <!-- info ketua kegiatan -->
                                             <div class="courses-info">
                                                  <div class="courses-author">
                                                       <span>{{ $item->nama_ketua }}</span> |
                                                       <small>Ketua Kegiatan</small>
                                                  </div>
                                             </div>
                                        </div>
                                   </div>
                              </div>
                         @endforeach
                         </div>
                    </div>
               </div>
          </div>
     </section>


     <!-- TESTIMONIAL -->
     <section id="testimonial">
          <div class="container">
               <div class="row">
                    <div class="col-md-12 col-sm-12">
                         <div class="section-title">
                              <h2>Ulasan Siswa <small> SMA AL-MANAR Cibarusah </small></h2>
                         </div>
                         <div class="owl-carousel owl-theme owl-client">
                              @foreach($ulasan as $item)
                              <div class="col-md-4 col-sm-4">
                                   <div class="item">
                                        <div class="tst-image">
                                             <img src="{{url('/assets/ulasan/'.$item->image)}}" class="img-responsive" style="width: 100%; height: 50px;" alt="">
                                        </div><br>
                                        <div class="tst-author">
                                             <h3>{{ $item->nama }}</h3>
                                             <span>{{ $item->jurusan }}</span>
                                        </div>
                                        <p>{{ $item->deskripsi }}</p>
                                        <div class="tst-rating">
                                             @if( $item->rating == 1 )
                                             <i class="fa fa-star"></i>
                                             @elseif( $item->rating == 2 )
                                             <i class="fa fa-star"></i>
                                             <i class="fa fa-star"></i>
                                             @elseif( $item->rating == 3 )
                                             <i class="fa fa-star"></i>
                                             <i class="fa fa-star"></i>
                                             <i class="fa fa-star"></i>
                                             @elseif( $item->rating == 4 )
                                             <i class="fa fa-star"></i>
                                             <i class="fa fa-star"></i>
                                             <i class="fa fa-star"></i>
                                             <i class="fa fa-star"></i>
                                             @elseif( $item->rating == 5 )
                                             <i class="fa fa-star"></i>
                                             <i class="fa fa-star"></i>
                                             <i class="fa fa-star"></i>
                                             <i class="fa fa-star"></i>
                                             <i class="fa fa-star"></i>
                                             @endif
                                        </div>
                                   </div>
                              </div>
                              @endforeach
                         </div>
                    </div>
               </div>
          </div>
     </section> 


     <!-- CONTACT -->
     <section id="contact">
          <div class="container">
               <div class="row">
                    <div class="col-md-6 col-sm-12">
                    	<div class="jumbotron">
                              <h1>E-Learning</h1>
                              <p class="lead" style="color: black">Belajar Dengan Online</p>
                              <hr>
                              <p style="color: black"> Pembelajaran lebih mudah dan menyenangkan kapanpun dan dimanapun</p>
                              <p class="lead">
                              {{-- url subdomain e - learning --}}
                              <a class="btn btn-primary btn-lg" href="https://pembelajaran.smaalmanarcibarusah.sch.id/" target="_blank" {{-- data-toggle="modal" data-target="#modalLogin" --}} role="button"><i class="fa fa-sign-in" aria-hidden="true"></i> Login 
                              </a>
                              </p>
					</div>
                    </div>

                    <div class="col-md-6 col-sm-12">
                         <p class="info">
                        	SMA AL-MANAR CIBARUSAH memiliki misi untuk meningkatkan mutu pendidikan yang mengacu pada nilai IPTEK bagi para siswanya sehingga salah satu langkah yang diterapkan adalah dengan menerapkan sistem pembelajaran secara elektronik atau proses belajar mengajar yang dilakukan secara daring/online.
                        <br><br>
                        	E-Learning sebagai bentuk tujuan guna para siswa terlatih mandiri dalam mendapatkan ilmu pengetahuan, memperluas wawasan dengan aktif membuka E-Learning, pembelajaran yang dapat dilakukan kapanpun dan dimanapun terutama disaat tidak dapat terlaksananya pembelajaran tatap muka.
                        </p> 
                    </div>
               </div>
          </div>
     </section>

{{-- modal login --}}
     {{-- <div class="modal fade" id="modalLogin" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
         <div class="modal-dialog" role="document">
           <div class="modal-content">
             <div class="modal-header">
               <h5 class="modal-title" id="exampleModalLabel">Informasi</h5>
               <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                 <span aria-hidden="true">×</span>
               </button>
             </div>
             <div class="modal-body">Fitur E-Learning masih dalam proses pengerjaan</div>
             <div class="modal-footer">
               <button class="btn btn-secondary" type="button" data-dismiss="modal">X</button>
             </div>
           </div>
         </div>
       </div> --}}
@endsection