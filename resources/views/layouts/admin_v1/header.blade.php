<div id="kt_header" class="kt-header kt-grid__item kt-header--fixed">
    <!-- Nếu cần menu ở đây -->
    <div class="kt-header-menu-wrapper" id="kt_header_menu_wrapper">
      <!-- Menu của bạn -->
    </div>
  
    <!-- Bắt đầu Header Topbar -->
    <div class="kt-header__topbar d-flex w-100">
      <div class="search d-flex align-items-center mr-auto">
        <fast-search></fast-search>
      </div>
      <div class="icon-group d-flex align-items-center">
        <svg xmlns="http://www.w3.org/2000/svg" style="margin-right: 18px;cursor: pointer;margin-left: 18px" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-settings-icon lucide-settings"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
        <svg xmlns="http://www.w3.org/2000/svg" style="cursor: pointer" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bell-icon lucide-bell"><path d="M10.268 21a2 2 0 0 0 3.464 0"/><path d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.673C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326"/></svg>
      </div>
      <div class="kt-header__topbar-item kt-header__topbar-item--user dropdown">
        <!-- Khu vực bấm dropdown -->
        <div class="kt-header__topbar-wrapper" data-toggle="dropdown" data-offset="0px,0px">
          <div class="kt-header__topbar-user">
            <!-- Chỉ hiển thị avatar -->
            <span class="kt-header__topbar-icon" id="header_topbar_user">
              <img 
                alt="Avatar" 
                class="rounded-circle" 
                width="40" 
                src="{{ asset('/images/avatar/man.jpg') }}"
              />
              <div style="padding-right: 0.75rem;">
                {{ auth()->user()->fullname() }}
              </div>
              <svg xmlns="http://www.w3.org/2000/svg" style="height: 18px;width: 18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </span>
          </div>
        </div>
        
  
        <!-- Dropdown hiển thị khi click -->
        <div class="dropdown-menu dropdown-menu-fit dropdown-menu-right dropdown-menu-anim dropdown-menu-top-unround dropdown-menu-xl">
          <!-- Phần đầu (thường có ảnh nền, avatar, tên) -->
          <div class="kt-user-card kt-user-card--skin-dark kt-notification-item-padding-x"
               style="background-image: url('{{ asset('/theme/admin_v1/media/misc/bg-1.jpg') }}');">
            <div class="kt-user-card__avatar">
              <!-- Avatar tùy theo giới tính -->
              @if (auth()->user()->gender === 1)
                <img alt="Pic" class="rounded-circle" width="50px" src="{{ asset('/images/avatar/man.jpg') }}"/>
              @else
                <img alt="Pic" class="rounded-circle" width="50px" src="{{ asset('/images/avatar/woman.jpg') }}"/>
              @endif
            </div>
            <div class="kt-user-card__name">
              {{ auth()->user()->fullname() }}
            </div>
            <!-- Nếu muốn có nút "Update Avatar" như ảnh mẫu -->
            <!--
            <div class="kt-user-card__badge">
              <a href="#" class="btn btn-success btn-sm btn-bold btn-font-md">Update Avatar</a>
            </div>
            -->
          </div>
  
          <!-- Phần nội dung menu -->
          <div class="kt-notification">
            <!-- Thêm các item menu như trong ảnh (Profile, Time Sheets, Notes...) -->
            <a href="{{ route('admin.user.edit', ['id' => auth()->user()->id]) }}" class="kt-notification__item">
              <div class="kt-notification__item-icon">
                <i class="flaticon2-calendar-3 kt-font-success"></i>
              </div>
              <div class="kt-notification__item-details">
                <div class="kt-notification__item-title kt-font-bold">
                  Thông tin cá nhân
                </div>
              </div>
            </a>
  
            {{-- <a href="#" class="kt-notification__item">
              <div class="kt-notification__item-icon">
                <i class="flaticon2-writing kt-font-warning"></i>
              </div>
              <div class="kt-notification__item-details">
                <div class="kt-notification__item-title kt-font-bold">
                  Trò chuyện
                </div>
              </div>
            </a> --}}
  
            <!-- Thêm các item khác nếu cần -->
  
            <!-- Cuối cùng: nút Logout -->
            <div class="kt-notification__custom kt-space-between">
              <a href="{{ route('logout') }}" class="btn btn-label btn-label-brand btn-sm btn-bold">
                Đăng xuất
              </a>
            </div>
          </div>
        </div>
        <!-- end dropdown -->
      </div>
      <!-- end: User Bar -->
    </div>
    <!-- end:: Header Topbar -->
  </div>