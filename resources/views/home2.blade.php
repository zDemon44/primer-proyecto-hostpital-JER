<x-app-layout>


    <div class="container py-3">
    <div class="d-flex flex-column flex-md-row align-items-center pb-3 mb-4 border-bottom">
    </div>

    <div class="pricing-header p-3 pb-md-4 mx-auto text-center">
      <h1 class="display-4 fw-normal text-body-emphasis">Bienvenido a JER Health Manager</h1>
      <p class="fs-5 text-body-secondary">Un sistema diseñado para optimizar la administración hospitalaria. Gestiona fácilmente pacientes, médicos, alergias y enfermedades con funciones de registro, edición y visualización. Simplifica la organización y mejora la eficiencia en la atención médica.</p>
    </div>
  </header>

  <main>
    <div class="row row-cols-1 row-cols-md-2 g-4 text-center justify-content-center">

      <!-- Tarjeta de Médicos -->
        <div class="col">
          <div class="card mb-4 rounded-3 shadow-sm">
              <div class="card-header py-3">
                  <h4 class="my-0 fw-normal">Médicos</h4>
              </div>
              <div class="card-body">
                  <h1 class="card-title pricing-card-title">{{ $totalMedicos }}</h1>
                  <ul class="list-unstyled mt-3 mb-4">
                      <h3>Médicos registrados en el sistema</h3>
                  </ul>
                  <a href="{{ route('medicos.index') }}" class="w-100 btn btn-lg btn-outline-primary">Ver Médicos</a>
              </div>
          </div>
        </div>


        <!-- Tarjeta 2 -->
        <div class="col">
          <div class="card mb-4 rounded-3 shadow-sm">
              <div class="card-header py-3">
                  <h4 class="my-0 fw-normal">Pacientes</h4>
              </div>
              <div class="card-body">
                  <h1 class="card-title pricing-card-title">{{ $totalPacientes }}</h1>
                  <ul class="list-unstyled mt-3 mb-4">
                      <h3>Pacientes registrados en el sistema</h3>
                  </ul>
                  <a href="{{ route('pacientes.index') }}" class="w-100 btn btn-lg btn-outline-primary">Ver Pacientes</a>
              </div>
          </div>
        </div>

        <!-- Tarjeta 3 -->
        <div class="col">
          <div class="card mb-4 rounded-3 shadow-sm">
              <div class="card-header py-3">
                  <h4 class="my-0 fw-normal">Alergias</h4>
              </div>
              <div class="card-body">
                  <h1 class="card-title pricing-card-title">{{ $totalAlergias }}</h1>
                  <ul class="list-unstyled mt-3 mb-4">
                      <h3>Alergias registradas en el sistema</h3>
                  </ul>
                  <a href="{{ route('alergias.index') }}" class="w-100 btn btn-lg btn-outline-primary">Ver Alergias</a>
              </div>
          </div>
        </div>

        <!-- Tarjeta 4 -->
        <div class="col">
          <div class="card mb-4 rounded-3 shadow-sm">
              <div class="card-header py-3">
                  <h4 class="my-0 fw-normal">Enfermedades</h4>
              </div>
              <div class="card-body">
                  <h1 class="card-title pricing-card-title">{{ $totalEnfermedades }}</h1>
                  <ul class="list-unstyled mt-3 mb-4">
                      <h3>Enfermedades registradas en el sistema</h3>
                  </ul>
                  <a href="{{ route('enfermedades.index') }}" class="w-100 btn btn-lg btn-outline-primary">Ver Enfermedades</a>
              </div>
          </div>
        </div>



      </div>
    </div>
</main>



<script src="../assets/dist/js/bootstrap.bundle.min.js"></script>

</x-app-layout>