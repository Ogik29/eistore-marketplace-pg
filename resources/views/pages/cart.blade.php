@extends('layouts.app')

@section('title')
    Store Cart Page
@endsection

@section('content')
    <!-- page content -->
    <div class="page-content page-cart">
      <!-- breadcrumb -->
      <section class="store-breadcrumbs" data-aos="fade-down" data-aos-delay="100">
        <div class="container">
          <div class="row">
            <div class="col-12">
              <nav>
                <ol class="breadcrumb">
                  <li class="breadcrumb-item">
                    <a href="{{ route('home') }}" class="">Home</a>
                  </li>
                  <li class="breadcrumb-item active">
                    Cart
                    <div class="bc ml-2 mt-1">(this is breadcrumb)</div>
                  </li>
                </ol>
              </nav>
            </div>
          </div>
        </div>
      </section>

      <!-- daftar item yang masuk cart -->
      <section class="store-cart">
        <div class="container">
          <div class="row" data-aos="fade-up" data-aos-delay="100">
            <!-- table -->
            <div class="col-12 table-responsive">
              <table class="table table-borderless table-cart">
                <!-- table head -->
                <th>
                  <tr>
                    <td>Image</td>
                    <td>Product &amp; Seller</td>
                    <td>Price</td>
                    <td>Menu</td>
                  </tr>
                </th>
                <tbody>
                  @php $totalPrice = 0 @endphp
                  @foreach ($carts as $cart)
                      <tr>
                        <td style="width: 20%">
                          @if ($cart->product->galleries)
                            <img src="{{ Storage::url($cart->product->galleries->first()->photos) }}" class="cart-image" alt="" />
                          @endif
                        </td>
                        <td style="width: 35%">
                          <div class="product-title">{{ $cart->product->name }}</div>
                          <div class="product-subtitle">{{ $cart->product->user->store_name }}</div>
                        </td>
                        <td style="width: 35%">
                          <div class="product-title">{{ number_format($cart->product->price) }}</div>
                          <div class="product-subtitle">Rp</div>
                        </td>
                        <td style="width: 20%">
                          <form action="{{ route('cart-delete', $cart->id) }}" method="post">
                            @method('delete')
                            @csrf
                            <button type="submit" class="btn btn-remove-cart">Remove</button>
                          </form>
                        </td>
                      </tr>
                      @php $totalPrice += $cart->product->price @endphp
                  @endforeach
                  
                </tbody>
              </table>
            </div>
            <!-- endtable -->
          </div>

          <!-- menambahkan garis (tag hr) untuk memisahkan tiap-tiap div -->
          <div class="row" data-aos="fade-up" data-aos-delay="150">
            <div class="col-12">
              <hr />
            </div>
            <div class="col-12">
              <h2 class="mb-4">Shipping Details</h2>
            </div>
          </div>
          <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->

          <form action="{{ route('checkout') }}" method="POST" id="locations" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="total_price" value="{{ $totalPrice }}">

            <!-- menambahkan form untuk menghitung barang di cart -->
            <div class="row mb-2" data-aos="fade-up" data-aos-delay="200">
              <div class="col-md-6">
                <!-- diberikan col-md-6 agar form-groupnya bisa 2 form karena 1 halaman maksimal 12 col -->
                <div class="form-group">
                  <label for="address_one">Address 1</label>
                  <input type="text" class="form-control" id="address_one" name="address_one" value="{{ $user->address_one }}" />
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="addres_two">Address 2</label>
                  <input type="text" class="form-control" id="addres_two" name="addres_two" value="{{ $user->address_two }}" />
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="provinces_id">Province</label>
                  <select name="provinces_id" id="provinces_id" class="form-control" v-if="provinces" v-model="provinces_id">
                    <option v-for="province in provinces" :value="province.id">@{{ province.name }}</option>
                  </select>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="regencies_id">Regency</label>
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

            <!-- menambahkan garis (tag hr) untuk memisahkan tiap-tiap div -->
            <div class="row" data-aos="fade-up" data-aos-delay="150">
              <div class="col-12">
                <hr />
              </div>
              <div class="col-12">
                <h2 class="mb-1">Payment Information</h2>
              </div>
            </div>
            <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->

            <div class="row" data-aos="fade-up" data-aos-delay="200">
              <div class="col-4 col-md-2">
                <div class="product-title">Rp.</div>
                <div class="product-subtitle">Country Tax</div>
              </div>
              <div class="col-4 col-md-3">
                <div class="product-title">Rp.</div>
                <div class="product-subtitle">Product Insurance</div>
              </div>
              <div class="col-4 col-md-2">
                <div class="product-title">Rp.</div>
                <div class="product-subtitle">Ship to {{ $user->regencies->name ?? 'Not specified' }}</div>
              </div>
              <div class="col-4 col-md-2">
                <div class="product-title text-success">Rp. {{ number_format($totalPrice ?? 0) }}</div>
                <div class="product-subtitle">Total</div>
              </div>
              <div class="col-8 col-md-3">
                <button type="submit" class="btn btn-success mt-4 px-4 btn-block">Checkout Now</button>
              </div>
            </div>
          </form>

        </div>
      </section>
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