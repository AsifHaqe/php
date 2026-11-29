  <div id="appointment" class="page-section">
    <div class="container">
      <h1 class="text-center wow fadeInUp">Make an Appointment</h1>

      <form class="main-form" method = "POST" action="{{url('appointment')}}">
        @csrf
        <div class="row mt-5 ">
          <div class="col-12 col-sm-6 py-2 wow fadeInLeft">
            <input type="text" name = "name" class="form-control" placeholder="Full name">
          </div>
          <div class="col-12 col-sm-6 py-2 wow fadeInRight">
            <input type="text" name = "email" class="form-control" placeholder="Email address..">
          </div>
          <div class="col-12 col-sm-6 py-2 wow fadeInLeft" data-wow-delay="300ms">
            <input type="date" name = "date" class="form-control">
          </div>
          <div class="col-12 col-sm-6 py-2 wow fadeInRight" data-wow-delay="300ms">
            <select name="doctor" id="department" class="custom-select">


              <option value="">Select Doctor</option>
              @foreach($doctors as $doctor)
              <option value="{{ $doctor->name }}">{{ $doctor->name }}---Speciality---{{ $doctor->speciality }}</option>
              @endforeach


            </select>
          </div>
          <div class="col-12 py-2 wow fadeInUp" data-wow-delay="300ms">
            <input type="text" name = "phone" class="form-control" placeholder="Number..">
          </div>
          <div class="col-12 py-2 wow fadeInUp" data-wow-delay="300ms">
            <textarea name="message" id="message" class="form-control" rows="6" placeholder="Enter message.."></textarea>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 mt-3 shadow-sm wow zoomIn">
          Request Appointment
          <span class="mai-arrow-forward ml-2" aria-hidden="true"></span>
        </button>
      </form>
    </div>
  </div>