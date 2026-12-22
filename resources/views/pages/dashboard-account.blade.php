@extends('layouts.dashboard')

@section('title')
  Account Setting
@endsection

@section('content')
  <!-- section content -->
  <div class="section-content section-dashboard-home" data-aos="fade-up">
    <div class="container-fluid">
      <div class="dashboard-heading">
        <h2 class="dashboard-title">My Account</h2>
        <p class="dashboard-subtitle">Update your current profile</p>
      </div>
      <div class="dashboard-content">
        <div class="row">
          <div class="col-12">
            <form action="{{ route('dashboard-settings-redirect', 'dashboard-settings-account') }}" method="POST" enctype="multipart/form-data" id="locations">
              @csrf
              @method('PUT')
              <div class="card">
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6">
                      <!-- diberikan col-md-6 agar form-groupnya bisa 2 form karena 1 halaman maksimal 12 col -->
                      <div class="form-group">
                        <label for="name">Your Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ $user->name }}" />
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="email">Your Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ $user->email }}" />
                      </div>
                    </div>

                    <div class="col-md-6">
                      <!-- diberikan col-md-6 agar form-groupnya bisa 2 form karena 1 halaman maksimal 12 col -->
                      <div class="form-group">
                        <label for="address_one">Address 1</label>
                        <input type="text" class="form-control" id="address_one" name="address_one" value="{{ $user->address_one }}" />
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="address_two">Address 2</label>
                        <input type="text" class="form-control" id="address_two" name="address_two" value="{{ $user->address_two }}" />
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="province">Province</label>
                        <select name="provinces_id" id="provinces_id" class="form-control" v-if="provinces" v-model="provinces_id">
                          <option v-for="province in provinces" :value="province.id">@{{ province.name }}</option>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="city">City</label>
                        <select name="regencies_id" id="regencies_id" class="form-control" v-if="regencies" v-model="regencies_id">
                          <option v-for="regency in regencies" :value="regency.id">@{{ regency.name }}</option>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="zip_code">Postal Code</label>
                        <input type="text" class="form-control" id="zip_code" name="zip_code" value="{{ $user->zip_code }}" />
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="country">Country</label>
                        <input type="text" class="form-control" id="country" name="country" value="{{ $user->country }}" />
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="phone_number">Phone Number</label>
                        <input type="text" class="form-control" id="phone_number" name="phone_number" value="{{ $user->phone_number }}" />
                      </div>
                    </div>
                  </div>

                  <!-- save button -->
                  <div class="row">
                    <div class="col text-right">
                      <button type="submit" class="btn btn-success px-5">Save Now</button>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('addon-script') {{-- menaruh script vue ini (tergantung pada page/file ini butuh atau tidak) setelah include script (blade) yang pada layouts.app --}}
    <script src="/vendor/vue/vue.js"></script>
    <!-- vue toasted digunakan untuk menampilkan notif pesan mengambang pada halaman browser -->
    <script src="https://unpkg.com/vue-toasted"></script>
    <!--axios untuk mengambil data dari backend-->
    <script src="https://unpkg.com/axios@1.13.2/dist/axios.min.js"></script>
    <script>
      var locations = new Vue({
        // elemen yang ada didalam sini akan di handle oleh vue js
        el: '#locations',
        mounted() {
          // mounted adalah script yang akan dijalankan saat vue jsnya muncul (saat membuka website)
          AOS.init();
          this.getProvincesData();
        },

        data: {
          provinces: null,
          regencies: null,
          provinces_id: @json($user->provinces_id),
          regencies_id: @json($user->regencies_id)
         },

        // fungsi methods adalah untuk menyimpan fungsi2 vue js yang nantinya akan dijalankan
        methods: {
          getProvincesData() {
            var self = this;
            axios.get('{{ route('api-provinces') }}')
              .then(function (response) {
                self.provinces = response.data;
                self.getRegenciesData();
              });
          },

          getRegenciesData() {
            var self = this;
            if (!self.provinces_id) {
              self.regencies = null;
              return;
            }

            axios.get('{{ url('api/regencies') }}/' + self.provinces_id)
              .then(function (response) {
                self.regencies = response.data;
              });
          },
        },

        watch: { // watch adalah fungsi yang akan dijalankan saat ada perubahan pada data (disini akan mengubah url saat provinces_id berubah)
          // saat provinces_id berubah maka fungsi getRegenciesData akan dijalankan
          provinces_id: function(val, oldval) {
            this.regencies_id = null;
            this.getRegenciesData();
          }
        }
      });
    </script>
@endpush