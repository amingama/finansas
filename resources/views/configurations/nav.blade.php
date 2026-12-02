<!-- Submenu Navigation Pills for Konfigurasaun Item -->
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body p-2">
        <div class="d-flex flex-wrap gap-1 align-items-center">
            <span class="small font-weight-bold text-muted px-2"><i class="bi bi-gear-fill me-1"></i>Konfigurasaun:</span>
            
            <a href="{{ route('configurations.directions.index') }}" 
               class="btn btn-sm {{ request()->routeIs('configurations.directions.*') ? 'btn-primary' : 'btn-outline-secondary' }} py-1 px-2">
                <i class="bi bi-building me-1"></i>1. Diresaun
            </a>
            
            <a href="{{ route('configurations.divisions.index') }}" 
               class="btn btn-sm {{ request()->routeIs('configurations.divisions.*') ? 'btn-primary' : 'btn-outline-secondary' }} py-1 px-2">
                <i class="bi bi-diagram-3 me-1"></i>2. Divizaun
            </a>
            
            <a href="{{ route('configurations.programs.index') }}" 
               class="btn btn-sm {{ request()->routeIs('configurations.programs.*') ? 'btn-primary' : 'btn-outline-secondary' }} py-1 px-2">
                <i class="bi bi-journal-bookmark me-1"></i>3. Programa
            </a>
            
            <a href="{{ route('configurations.sub-programs.index') }}" 
               class="btn btn-sm {{ request()->routeIs('configurations.sub-programs.*') ? 'btn-primary' : 'btn-outline-secondary' }} py-1 px-2">
                <i class="bi bi-journal-text me-1"></i>4. Sub Programa
            </a>
            
            <a href="{{ route('configurations.activities.index') }}" 
               class="btn btn-sm {{ request()->routeIs('configurations.activities.*') ? 'btn-primary' : 'btn-outline-secondary' }} py-1 px-2">
                <i class="bi bi-activity me-1"></i>5. Atividade
            </a>
            
            <a href="{{ route('configurations.categories.index') }}" 
               class="btn btn-sm {{ request()->routeIs('configurations.categories.*') ? 'btn-primary' : 'btn-outline-secondary' }} py-1 px-2">
                <i class="bi bi-tags me-1"></i>6. Kategoria
            </a>
            
            <a href="{{ route('configurations.rubrics.index') }}" 
               class="btn btn-sm {{ request()->routeIs('configurations.rubrics.*') ? 'btn-primary' : 'btn-outline-secondary' }} py-1 px-2">
                <i class="bi bi-tag me-1"></i>7. Rúbrika
            </a>
            
            <a href="{{ route('configurations.sub-rubrics.index') }}" 
               class="btn btn-sm {{ request()->routeIs('configurations.sub-rubrics.*') ? 'btn-primary' : 'btn-outline-secondary' }} py-1 px-2">
                <i class="bi bi-bookmark me-1"></i>8. Sub Rúbrika
            </a>
            
            <a href="{{ route('configurations.fiscal-years.index') }}" 
               class="btn btn-sm {{ request()->routeIs('configurations.fiscal-years.*') ? 'btn-primary' : 'btn-outline-secondary' }} py-1 px-2">
                <i class="bi bi-calendar3 me-1"></i>9. Tinan Fiskál
            </a>
            
            <a href="{{ route('configurations.statuses.index') }}" 
               class="btn btn-sm {{ request()->routeIs('configurations.statuses.*') ? 'btn-primary' : 'btn-outline-secondary' }} py-1 px-2">
                <i class="bi bi-check-circle me-1"></i>10. Status
            </a>
            
            <a href="{{ route('configurations.funding-sources.index') }}" 
               class="btn btn-sm {{ request()->routeIs('configurations.funding-sources.*') ? 'btn-primary' : 'btn-outline-secondary' }} py-1 px-2">
                <i class="bi bi-cash me-1"></i>11. Fontes
            </a>
            
            <a href="{{ route('configurations.locations.index') }}" 
               class="btn btn-sm {{ request()->routeIs('configurations.locations.*') ? 'btn-primary' : 'btn-outline-secondary' }} py-1 px-2">
                <i class="bi bi-geo-alt me-1"></i>12. Lokal
            </a>
        </div>
    </div>
</div>
