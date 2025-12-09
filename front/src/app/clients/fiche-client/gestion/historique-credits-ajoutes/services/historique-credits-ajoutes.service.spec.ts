import { TestBed } from '@angular/core/testing';

import { HistoriqueCreditsAjoutesService } from './historique-credits-ajoutes.service';

describe('HistoriqueCreditsAjoutesService', () => {
  let service: HistoriqueCreditsAjoutesService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(HistoriqueCreditsAjoutesService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
