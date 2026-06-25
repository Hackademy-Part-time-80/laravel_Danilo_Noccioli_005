<x-main>
  <div class="container mt-5">
    <form action="/invia-contatto" method="POST">
      @csrf

      @if(session('success'))
      <div class="alert alert-success">
        {{session('success')}}
      </div>
      @endif

      <div class="mb-3">
        <label class="form-label" for="inputName">Nome Cognome</label>
        <input class="form-control" required type="text" id="inputName" name="name" value="{{old('name')}}">

        @error('name')
        <div class="alert alert-danger" role="alert">
          {{$message}}
        </div>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label" for="inputEmail">Email</label>
        <input class="form-control" required type="text" id="inputEmail" name="email" value="{{old('email')}}">

        @error('email')
        <div class="alert alert-danger" role="alert">
          {{$message}}
        </div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="telefono" class="form-label fw-semibold">Telefono</label>
        <input type="tel" class="form-control form-control-lg" required id="inputTelefono" name="telefono" placeholder="+39 333 000 0000" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9+\s]/g, '')" value="{{old('telefono')}}">

        @error('telefono')
        <div class="alert alert-danger" role="alert">
          {{$message}}
        </div>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label" for="input">Messaggio</label>
        <textarea class="form-control" required name="message" cols="20" rows="10">{{old('name')}}</textarea>

        @error('message')
        <div class="alert alert-danger" role="alert">
          {{$message}}
        </div>
        @enderror
      </div>


      <div class="form-check">
        <input class="form-check-input" type="radio" name="radioDefault" id="radioDefault1" required>
        <label class="form-check-label" for="radioDefault1">
          Maschio
        </label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="radioDefault" id="radioDefault2" checked required>
        <label class="form-check-label" for="radioDefault2">
          Femmina
        </label>

        @error('name')
        <div class="alert alert-danger" role="alert">
          {{$message}}
        </div>
        @enderror
      </div>

      <button type="submit" class="btn btn-primary">Invia</button>
      <button type="reset" class="btn btn-danger">Pulisci campi</button>
    </form>
  </div>
</x-main>