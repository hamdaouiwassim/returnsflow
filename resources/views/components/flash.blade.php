@if (session('success'))
  <div class="mb-6 flex items-start gap-3 rounded-xl bg-gradient-to-r from-emerald-50 to-green-50 text-emerald-800 px-6 py-4 border border-emerald-200/60 shadow-lg backdrop-blur-sm animate-in slide-in-from-top-2 duration-500">
    <div class="p-2 bg-emerald-100 rounded-lg">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5 text-emerald-600">
        <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-2.59a.75.75 0 1 0-1.22-.88l-3.236 4.49L9.53 11.47a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd"/>
      </svg>
    </div>
    <div class="flex-1">
      <p class="font-semibold text-emerald-900">Succès !</p>
      <p class="text-emerald-700 mt-1">{{ session('success') }}</p>
    </div>
    <button type="button" class="text-emerald-400 hover:text-emerald-600 transition-colors duration-200" onclick="this.parentElement.remove()">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
        <path fill-rule="evenodd" d="M5.47 5.47a.75.75 0 011.06 0L12 10.94l5.47-5.47a.75.75 0 111.06 1.06L13.06 12l5.47 5.47a.75.75 0 11-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 01-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 010-1.06z" clip-rule="evenodd"/>
      </svg>
    </button>
  </div>
@endif

@if (session('error'))
  <div class="mb-6 flex items-start gap-3 rounded-xl bg-gradient-to-r from-red-50 to-pink-50 text-red-800 px-6 py-4 border border-red-200/60 shadow-lg backdrop-blur-sm animate-in slide-in-from-top-2 duration-500">
    <div class="p-2 bg-red-100 rounded-lg">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5 text-red-600">
        <path fill-rule="evenodd" d="M9.401 3.003c1.155-2 4.043-2 5.197 0l7.355 12.748c1.154 2-.29 4.5-2.599 4.5H4.645c-2.309 0-3.752-2.5-2.598-4.5L9.4 3.003zM12 8.25a.75.75 0 01.75.75v3.75a.75.75 0 01-1.5 0V9a.75.75 0 01.75-.75zm0 8.25a.75.75 0 100-1.5.75.75 0 000 1.5z" clip-rule="evenodd"/>
      </svg>
    </div>
    <div class="flex-1">
      <p class="font-semibold text-red-900">Erreur !</p>
      <p class="text-red-700 mt-1">{{ session('error') }}</p>
    </div>
    <button type="button" class="text-red-400 hover:text-red-600 transition-colors duration-200" onclick="this.parentElement.remove()">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
        <path fill-rule="evenodd" d="M5.47 5.47a.75.75 0 011.06 0L12 10.94l5.47-5.47a.75.75 0 111.06 1.06L13.06 12l5.47 5.47a.75.75 0 11-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 01-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 010-1.06z" clip-rule="evenodd"/>
      </svg>
    </button>
  </div>
@endif

@if (session('warning'))
  <div class="mb-6 flex items-start gap-3 rounded-xl bg-gradient-to-r from-amber-50 to-yellow-50 text-amber-800 px-6 py-4 border border-amber-200/60 shadow-lg backdrop-blur-sm animate-in slide-in-from-top-2 duration-500">
    <div class="p-2 bg-amber-100 rounded-lg">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5 text-amber-600">
        <path fill-rule="evenodd" d="M9.401 3.003c1.155-2 4.043-2 5.197 0l7.355 12.748c1.154 2-.29 4.5-2.599 4.5H4.645c-2.309 0-3.752-2.5-2.598-4.5L9.4 3.003zM12 8.25a.75.75 0 01.75.75v3.75a.75.75 0 01-1.5 0V9a.75.75 0 01.75-.75zm0 8.25a.75.75 0 100-1.5.75.75 0 000 1.5z" clip-rule="evenodd"/>
      </svg>
    </div>
    <div class="flex-1">
      <p class="font-semibold text-amber-900">Attention !</p>
      <p class="text-amber-700 mt-1">{{ session('warning') }}</p>
    </div>
    <button type="button" class="text-amber-400 hover:text-amber-600 transition-colors duration-200" onclick="this.parentElement.remove()">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
        <path fill-rule="evenodd" d="M5.47 5.47a.75.75 0 011.06 0L12 10.94l5.47-5.47a.75.75 0 111.06 1.06L13.06 12l5.47 5.47a.75.75 0 11-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 01-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 010-1.06z" clip-rule="evenodd"/>
      </svg>
    </button>
  </div>
@endif

@if (session('info'))
  <div class="mb-6 flex items-start gap-3 rounded-xl bg-gradient-to-r from-blue-50 to-indigo-50 text-blue-800 px-6 py-4 border border-blue-200/60 shadow-lg backdrop-blur-sm animate-in slide-in-from-top-2 duration-500">
    <div class="p-2 bg-blue-100 rounded-lg">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5 text-blue-600">
        <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm8.706-1.442c1.146-.573 2.437.463 2.126 1.706l-.709 2.836.042-.02a.75.75 0 0 1 .67 1.34l-.04.022c-1.147.573-2.438-.463-2.127-1.706l.71-2.836-.042.02a.75.75 0 1 1-.671-1.34l.041-.022ZM12 9a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z" clip-rule="evenodd"/>
      </svg>
    </div>
    <div class="flex-1">
      <p class="font-semibold text-blue-900">Information</p>
      <p class="text-blue-700 mt-1">{{ session('info') }}</p>
    </div>
    <button type="button" class="text-blue-400 hover:text-blue-600 transition-colors duration-200" onclick="this.parentElement.remove()">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
        <path fill-rule="evenodd" d="M5.47 5.47a.75.75 0 011.06 0L12 10.94l5.47-5.47a.75.75 0 111.06 1.06L13.06 12l5.47 5.47a.75.75 0 11-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 01-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 010-1.06z" clip-rule="evenodd"/>
      </svg>
    </button>
  </div>
@endif

@if ($errors->any())
  <div class="mb-6 rounded-xl bg-gradient-to-r from-red-50 to-pink-50 text-red-800 px-6 py-4 border border-red-200/60 shadow-lg backdrop-blur-sm animate-in slide-in-from-top-2 duration-500">
    <div class="flex items-start gap-3">
      <div class="p-2 bg-red-100 rounded-lg">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5 text-red-600">
          <path fill-rule="evenodd" d="M9.401 3.003c1.155-2 4.043-2 5.197 0l7.355 12.748c1.154 2-.29 4.5-2.599 4.5H4.645c-2.309 0-3.752-2.5-2.598-4.5L9.4 3.003zM12 8.25a.75.75 0 01.75.75v3.75a.75.75 0 01-1.5 0V9a.75.75 0 01.75-.75zm0 8.25a.75.75 0 100-1.5.75.75 0 000 1.5z" clip-rule="evenodd"/>
        </svg>
      </div>
      <div class="flex-1">
        <p class="font-semibold text-red-900">Veuillez corriger les erreurs suivantes :</p>
        <ul class="list-disc ml-6 mt-3 space-y-1 text-red-700">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      <button type="button" class="text-red-400 hover:text-red-600 transition-colors duration-200" onclick="this.parentElement.remove()">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
          <path fill-rule="evenodd" d="M5.47 5.47a.75.75 0 011.06 0L12 10.94l5.47-5.47a.75.75 0 111.06 1.06L13.06 12l5.47 5.47a.75.75 0 11-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 01-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 010-1.06z" clip-rule="evenodd"/>
        </svg>
      </button>
    </div>
  </div>
@endif