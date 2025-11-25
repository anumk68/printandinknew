  <div class="col-md-4 left-side-bar-out mt-4 mb-4">
      <div class="left-side-bar">
          <div class="user-name-img row">
              <div class="col-4 px-1">
                  <div class="image-out-shell-2">
                      {{-- <img src="https://secure.gravatar.com/avatar/2e9b6479817d08234c375e8e2f45454e6a072b4f0e39988c4c7a44a5418f9422?s=180&d=retro&r=g"
                          alt=""> --}}
                      <img src="{{ $user_details->profile_picture ? asset('public/uploads/' . $user_details->profile_picture) : 'https://secure.gravatar.com/avatar/2e9b6479817d08234c375e8e2f45454e6a072b4f0e39988c4c7a44a5418f9422?s=180&d=retro&r=g' }}"
                          alt="user image">
                  </div>
              </div>
              <div class="col-8 align-content-center">
                  <h6 class="mb-0">{{ $user_details->user_name }}</h6>
                  <p>{{ $user_details->email }}</p>
              </div>
          </div>



          <ul id="user-dash-ul">
              <li class="{{ request()->is('my-account/dashboard') ? 'active' : '' }}">
                  <a href="{{ asset('/my-account/dashboard') }}">
                      <i class="fa-solid fa-house"></i> Dashboard
                  </a>
              </li>
              <li class="{{ request()->is('/my-account/wishlist') ? 'active' : '' }}">
                  <a href="{{ asset('/my-account/wishlist') }}">
                      <i class="fa-solid fa-heart"></i> Wishlist
                  </a>
              </li>
              <li class="{{ request()->is('my-account/orders') ? 'active' : '' }}">
                  <a href="{{ asset('/my-account/orders') }}">
                      <i class="fa-solid fa-bag-shopping"></i> Orders
                  </a>
              </li>
              <li class="{{ request()->is('my-account/downloads') ? 'active' : '' }}">
                  <a href="{{ asset('/my-account/downloads') }}">
                      <i class="fa-solid fa-cloud-arrow-down"></i> Downloads
                  </a>
              </li>
              <li class="{{ request()->is('my-account/edit-address') ? 'active' : '' }}">
                  <a href="{{ asset('/my-account/edit-address') }}">
                      <i class="fa-solid fa-location-dot"></i> Addresses
                  </a>
              </li>
              <li class="{{ request()->is('my-account/edit-account') ? 'active' : '' }}">
                  <a href="{{ asset('/my-account/edit-account') }}">
                      <i class="fa-solid fa-user"></i> Account details
                  </a>
              </li>
          </ul>

      </div>
  </div>
