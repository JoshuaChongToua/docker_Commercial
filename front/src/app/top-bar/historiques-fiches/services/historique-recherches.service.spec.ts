import { TestBed } from '@angular/core/testing';

import { HistoriqueRecherchesService } from './historique-recherches.service';

describe('HistoriqueRecherchesService', () => {
  let service: HistoriqueRecherchesService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(HistoriqueRecherchesService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
