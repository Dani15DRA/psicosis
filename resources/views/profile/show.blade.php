@extends('adminlte::page')

@section('title', 'Mi Perfil')

@section('content_header')
@stop

@section('css')
<link href="{{ asset('css/main.css') }}" rel="stylesheet">
<style>
    .profile-page {
        max-width: 900px;
        margin-left: auto ;
        margin-right: auto ;
        padding-top: 4%;
    }
    
    .profile-header-section {
        text-align: center;
        margin-bottom: 3rem;
    }
    
    .profile-title {
        font-size: 1.75rem;
        font-weight: 600;
        color: #334a81;
        margin-bottom: 0.5rem;
    }
    
    .profile-subtitle {
        color: #6c757d;
        font-size: 0.95rem;
    }
    
    .profile-content {
        background: transparent;
        padding-bottom: 2rem;
    }
    
    .alert-simple {
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
        border-radius: 4px;
        border-left: 3px solid;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .alert-success-simple {
        background: #f0f9f4;
        color: #1e7e34;
        border-left-color: #27b949;
    }
    
    .alert-error-simple {
        background: #fef2f2;
        color: #c82333;
        border-left-color: #e83345;
    }
    
    .alert-close-btn {
        background: none;
        border: none;
        font-size: 1.25rem;
        color: inherit;
        opacity: 0.6;
        cursor: pointer;
        padding: 0;
        line-height: 1;
    }
    
    .alert-close-btn:hover {
        opacity: 1;
    }
    
    .avatar-container {
        text-align: center;
        padding: 0rem 0;
        margin-bottom: 2.5rem;
        border-bottom: 1px solid rgba(0,0,0,0.08);
    }
    
    .avatar-image {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #334a81;
        margin-bottom: 1.25rem;
        transition: border-color 0.3s ease;
    }
    
    .avatar-image:hover {
        border-color: #1f2b45;
    }
    
    .user-name {
        font-size: 1.4rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }
    
    .user-role {
        display: inline-block;
        padding: 0.25rem 0.85rem;
        background: #e9ecef;
        color: #334a81;
        border-radius: 3px;
        font-size: 0.875rem;
        font-weight: 500;
    }
    
    .upload-area {
        margin-top: 2rem;
    }
    
    .form-label {
        font-weight: 500;
        color: #2c3e50;
        margin-bottom: 0.75rem;
        display: block;
    }
    
    .upload-zone {
        display: block;
        width: 100%;
        padding: 2rem;
        background: rgba(255, 255, 255, 0.7);
        border: 2px dashed #cbd5e0;
        border-radius: 4px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .upload-zone:hover {
        background: rgba(255, 255, 255, 0.9);
        border-color: #334a81;
    }
    
    .upload-zone.has-file {
        background: rgba(232, 240, 254, 0.6);
        border-color: #334a81;
        border-style: solid;
    }
    
    .upload-zone-icon {
        font-size: 2.5rem;
        color: #6c757d;
        margin-bottom: 0.75rem;
    }
    
    .upload-zone:hover .upload-zone-icon {
        color: #334a81;
    }
    
    .upload-zone-text {
        color: #495057;
        font-size: 0.95rem;
        margin: 0;
    }
    
    .upload-zone-text strong {
        color: #334a81;
        font-weight: 600;
    }
    
    .file-name-display {
        margin-top: 0.5rem;
        display: none;
        color: #334a81;
        font-weight: 500;
    }
    
    .hidden-input {
        position: absolute;
        width: 1px;
        height: 1px;
        opacity: 0;
        pointer-events: none;
    }
    
    .file-info {
        margin-top: 0.75rem;
        font-size: 0.85rem;
        color: #6c757d;
    }
    
    .button-group {
        display: flex;
        gap: 0.75rem;
        margin-top: 2rem;
        justify-content: center;
    }
    
    .btn-custom {
        padding: 0.65rem 1.75rem;
        border-radius: 4px;
        font-weight: 500;
        font-size: 0.95rem;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
    }
    
    .btn-primary-custom {
        background: #334a81;
        color: white;
    }
    
    .btn-primary-custom:hover {
        background: #1f2b45;
        color: white;
    }
    
    .btn-secondary-custom {
        background: #f8f9fa;
        color: #495057;
        border: 1px solid #dee2e6;
    }
    
    .btn-secondary-custom:hover {
        background: #e9ecef;
        color: #2c3e50;
        text-decoration: none;
    }
    
    .error-message {
        color: #e83345;
        font-size: 0.875rem;
        margin-top: 0.5rem;
        font-weight: 500;
    }
</style>
@stop

@section('content')
    <div class="profile-page">
        <div class="profile-header-section">
            <h1 class="profile-title">Mi Perfil</h1>
            <p class="profile-subtitle">Gestiona tu información personal</p>
        </div>
        
        <div class="profile-content">
            @if(session('success'))
                <div class="alert-simple alert-success-simple">
                    <span>{{ session('success') }}</span>
                    <button type="button" class="alert-close-btn" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert-simple alert-error-simple">
                    <span>{{ session('error') }}</span>
                    <button type="button" class="alert-close-btn" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="avatar-container">
                <img src="{{ Auth::user()->adminlte_image() }}" 
                     alt="Foto de perfil" 
                     class="avatar-image"
                     id="avatarPreview">
                <h2 class="user-name">{{ Auth::user()->adminlte_username() }}</h2>
                <span class="user-role">{{ Auth::user()->adminlte_desc() }}</span>
            </div>

            <form action="{{ route('profile.update.photo') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="upload-area">
                    <label class="form-label">Foto de perfil</label>
                    
                    <label for="avatar" class="upload-zone" id="uploadZone">
                        <div class="upload-zone-icon">
                            <i class="fas fa-camera"></i>
                        </div>
                        <p class="upload-zone-text">
                            <strong>Selecciona una imagen</strong> o arrastra aquí
                        </p>
                        <p class="file-name-display" id="fileNameDisplay"></p>
                    </label>
                    
                    <input type="file" 
                           class="hidden-input @error('avatar') is-invalid @enderror" 
                           id="avatar" 
                           name="avatar" 
                           accept="image/*">
                    
                    @error('avatar')
                        <div class="error-message">
                            {{ $message }}
                        </div>
                    @enderror
                    
                    <div class="file-info">
                        JPEG, PNG, JPG o GIF · Máximo 2MB
                    </div>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn-custom btn-primary-custom">
                        <i class="fas fa-save"></i>
                        <span>Guardar</span>
                    </button>
                    <a href="{{ url('dashboard') }}" class="btn-custom btn-secondary-custom">
                        <i class="fas fa-times"></i>
                        <span>Cancelar</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
@stop

@section('js')
    <script>
        const avatarInput = document.getElementById('avatar');
        const uploadZone = document.getElementById('uploadZone');
        const fileNameDisplay = document.getElementById('fileNameDisplay');
        const avatarPreview = document.getElementById('avatarPreview');

        // Cambio de archivo
        avatarInput.addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                const file = this.files[0];
                
                // Mostrar nombre
                fileNameDisplay.textContent = file.name;
                fileNameDisplay.style.display = 'block';
                uploadZone.classList.add('has-file');
                
                // Vista previa
                const reader = new FileReader();
                reader.onload = function(event) {
                    avatarPreview.src = event.target.result;
                };
                reader.readAsDataURL(file);
            }
        });

        // Drag over
        uploadZone.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.style.background = 'rgba(255, 255, 255, 0.9)';
            this.style.borderColor = '#334a81';
        });

        // Drag leave
        uploadZone.addEventListener('dragleave', function(e) {
            e.preventDefault();
            if (!avatarInput.files.length) {
                this.style.background = 'rgba(255, 255, 255, 0.7)';
                this.style.borderColor = '#cbd5e0';
            }
        });

        // Drop
        uploadZone.addEventListener('drop', function(e) {
            e.preventDefault();
            
            if (e.dataTransfer.files.length) {
                avatarInput.files = e.dataTransfer.files;
                const event = new Event('change', { bubbles: true });
                avatarInput.dispatchEvent(event);
            }
        });

        // Auto cerrar alertas
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert-simple');
            alerts.forEach(function(alert) {
                $(alert).fadeOut('slow');
            });
        }, 5000);
    </script>
@stop