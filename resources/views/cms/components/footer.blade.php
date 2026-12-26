<!-- ===== 10. FOOTER & EMERGENCY CONTACTS ===== -->
<footer id="contacts">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4">
        <h5>Khagrachari District Bar Association</h5>
        <p>Serving advocates and the public of Khagrachari with integrity, independence and respect for the rule of law.</p>
        <div class="social">
          <a href="https://www.facebook.com/profile.php?id=100051726283104" target="__blank" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
          {{-- <a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
          <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a> --}}
          <a href="mailto:khagracharibar1993@gmail.com" aria-label="Email">
              <i class="bi bi-envelope"></i>
          </a>
        </div>
      </div>
      <div class="col-6 col-lg-2">
        <h5>Quick links</h5>
        <ul>
          <li><a href="{{ route('about') }}">About</a></li>
          <li><a href="{{ route('committee') }}">Committee</a></li>
          <li><a href="{{ route('notices') }}">Notices</a></li>
          <li><a href="{{ route('events.index') }}">Events</a></li>
          <li><a href="{{ route('articles') }}">Articles</a></li>
          <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
      </div>
      <div class="col-lg-6">
        <h5><i class="bi bi-telephone-fill me-2 text-warning"></i>Emergency contacts, Khagrachari</h5>
        <!-- Replace each number with the verified local number before launch -->
        <ul class="emg row row-cols-1 row-cols-sm-2 gx-4">
          <li class="col"><span>National Emergency</span><b>999</b></li>
          <li class="col"><span>Fire Service</span><b>01901-021661</b></li>
          <li class="col"><span>Police Station</span><b>01853-131209</b></li>
          <li class="col"><span>Sadar Hospital</span><b>0371-61523</b></li>
          {{-- <li class="col"><span>Bar Association Office</span><b>01853-131209</b></li> --}}
          <li class="col"><span>Press Club</span><b>01534-975529</b></li>
          <li class="col"><span>District Commissioner</span><b>01550-604500</b></li>
          <li class="col"><span>Ambulance</span><b>01568-735254</b></li>
        </ul>
      </div>
    </div>
    <div class="copy d-flex flex-wrap justify-content-between gap-2">
      <span>© <span id="yr"></span> Khagrachari District Bar Association. All rights reserved.</span>
      <span>Khagrachari, Chattogram Division, Bangladesh</span>
    </div>
  </div>
</footer>