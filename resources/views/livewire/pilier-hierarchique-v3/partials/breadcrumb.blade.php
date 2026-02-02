<!-- Breadcrumb de navigation compact et responsive -->
<style>
    .breadcrumb-container {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-bottom: 2px solid #dee2e6;
        padding: 0.8rem 1rem;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    
    .breadcrumb-container::-webkit-scrollbar {
        display: none;
    }
    
    .breadcrumb-nav {
        min-width: max-content;
    }
    
    .breadcrumb {
        margin: 0;
        display: flex;
        flex-wrap: nowrap !important;
        align-items: center;
        white-space: nowrap;
        font-size: 0.85rem;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    
    .breadcrumb::-webkit-scrollbar {
        display: none;
    }
    
    .breadcrumb-item {
        display: flex;
        align-items: center;
        flex-shrink: 0;
    }
    
    .breadcrumb-text {
        font-size: 0.8rem;
        line-height: 1.2;
        max-width: 120px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        display: inline-block;
    }
    
    .breadcrumb-link {
        font-size: 0.8rem !important;
        padding: 0.2rem 0.4rem !important;
        border-radius: 4px;
        transition: all 0.2s ease;
    }
    
    .breadcrumb-link:hover {
        background-color: rgba(0,123,255,0.1);
        color: #007bff !important;
    }
    
    .breadcrumb-separator {
        display: flex;
        align-items: center;
        flex-shrink: 0;
        margin: 0 0.3rem;
    }
    
    .breadcrumb-separator i {
        font-size: 0.7rem;
    }
    
    .breadcrumb-mobile-indicator {
        display: none;
    }
    
    /* Force le breadcrumb à rester sur une ligne */
    .breadcrumb-container * {
        box-sizing: border-box;
    }
    
    .breadcrumb li {
        display: flex !important;
        align-items: center !important;
        flex-shrink: 0 !important;
        white-space: nowrap !important;
    }
    
    .breadcrumb li:not(:last-child) {
        margin-right: 0.3rem;
    }
    
    /* Override Bootstrap classes */
    .breadcrumb {
        flex-wrap: nowrap !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
        min-width: max-content !important;
    }
    
    .breadcrumb-item {
        flex-shrink: 0 !important;
        white-space: nowrap !important;
    }
    
    /* Force absolue pour les écrans étroits */
    @media (max-width: 575px) {
        .breadcrumb-container {
            padding: 0.3rem 0.4rem !important;
            overflow-x: auto !important;
        }
        
        .breadcrumb {
            display: flex !important;
            flex-wrap: nowrap !important;
            overflow-x: auto !important;
            width: max-content !important;
            min-width: 100% !important;
            font-size: 0.6rem !important;
        }
        
        .breadcrumb li {
            display: inline-flex !important;
            flex-shrink: 0 !important;
            white-space: nowrap !important;
            margin-right: 0.1rem !important;
        }
        
        .breadcrumb-text {
            max-width: 35px !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            font-size: 0.55rem !important;
        }
        
        .breadcrumb-link {
            white-space: nowrap !important;
            font-size: 0.55rem !important;
            padding: 0.02rem 0.15rem !important;
            max-width: 35px !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
        
        .breadcrumb-separator {
            margin: 0 0.05rem !important;
            flex-shrink: 0 !important;
        }
        
        .breadcrumb-separator i {
            font-size: 0.45rem !important;
        }
    }
    
    /* Responsive optimizations */
    @media (max-width: 768px) {
        .breadcrumb-container {
            padding: 0.6rem 0.8rem;
        }
        
        .breadcrumb {
            font-size: 0.75rem;
            flex-wrap: nowrap !important;
            overflow-x: auto !important;
        }
        
        .breadcrumb-text {
            font-size: 0.7rem;
            max-width: 80px;
            white-space: nowrap !important;
        }
        
        .breadcrumb-link {
            font-size: 0.7rem !important;
            padding: 0.15rem 0.3rem !important;
            white-space: nowrap !important;
        }
        
        .breadcrumb-separator {
            margin: 0 0.2rem;
            flex-shrink: 0 !important;
        }
        
        .breadcrumb-separator i {
            font-size: 0.6rem;
        }
    }
    
    @media (max-width: 576px) {
        .breadcrumb-container {
            padding: 0.5rem 0.6rem;
        }
        
        .breadcrumb {
            font-size: 0.7rem;
            flex-wrap: nowrap !important;
            overflow-x: auto !important;
        }
        
        .breadcrumb-text {
            font-size: 0.65rem;
            max-width: 60px;
            white-space: nowrap !important;
        }
        
        .breadcrumb-link {
            font-size: 0.65rem !important;
            padding: 0.1rem 0.25rem !important;
            white-space: nowrap !important;
        }
        
        .breadcrumb-separator {
            margin: 0 0.15rem;
            flex-shrink: 0 !important;
        }
        
        .breadcrumb-separator i {
            font-size: 0.55rem;
        }
    }
    
    @media (max-width: 600px) {
        .breadcrumb-container {
            padding: 0.4rem 0.5rem;
        }
        
        .breadcrumb {
            flex-wrap: nowrap !important;
            overflow-x: auto !important;
            font-size: 0.65rem;
        }
        
        .breadcrumb-text {
            max-width: 45px;
            white-space: nowrap !important;
            font-size: 0.6rem;
        }
        
        .breadcrumb-link {
            white-space: nowrap !important;
            font-size: 0.6rem !important;
            padding: 0.05rem 0.2rem !important;
        }
        
        .breadcrumb-separator {
            margin: 0 0.08rem;
            flex-shrink: 0 !important;
        }
        
        .breadcrumb-separator i {
            font-size: 0.5rem;
        }
    }
    
    @media (max-width: 480px) {
        .breadcrumb {
            flex-wrap: nowrap !important;
            overflow-x: auto !important;
        }
        
        .breadcrumb-text {
            max-width: 40px;
            white-space: nowrap !important;
        }
        
        .breadcrumb-link {
            white-space: nowrap !important;
        }
        
        .breadcrumb-separator {
            margin: 0 0.05rem;
            flex-shrink: 0 !important;
        }
    }
</style>

<div class="breadcrumb-container">
    <nav aria-label="breadcrumb" class="breadcrumb-nav">
        <ol class="breadcrumb">
            @foreach($breadcrumb as $index => $item)
                @if($index > 0)
                    <li class="breadcrumb-separator">
                        <i class="fas fa-chevron-right text-muted"></i>
                    </li>
                @endif
                
                <li class="breadcrumb-item {{ $index === count($breadcrumb) - 1 ? 'active' : '' }}" 
                    aria-current="{{ $index === count($breadcrumb) - 1 ? 'page' : '' }}">
                    
                    @if($item['action'] && $index < count($breadcrumb) - 1)
                        <!-- Niveaux parents : afficher seulement le code -->
                        <button type="button" 
                                class="btn btn-link p-0 text-decoration-none breadcrumb-link" 
                                wire:click="{{ $item['action'] }}"
                                title="Retour vers {{ $item['label'] }}">
                            <span class="breadcrumb-text">{{ $item['code'] ?? $item['label'] }}</span>
                        </button>
                    @else
                        <!-- Niveau actuel : afficher code + libellé -->
                        <span class="breadcrumb-text fw-bold {{ $index === count($breadcrumb) - 1 ? 'text-primary' : '' }}">
                            @if($index === count($breadcrumb) - 1)
                                <span class="d-none d-sm-inline">{{ $item['code'] ?? '' }} {{ $item['label'] }}</span>
                                <span class="d-inline d-sm-none">{{ $item['code'] ?? $item['label'] }}</span>
                            @else
                                {{ $item['code'] ?? $item['label'] }}
                            @endif
                        </span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
</div>
