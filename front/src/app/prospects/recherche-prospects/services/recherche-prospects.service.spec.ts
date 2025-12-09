import { TestBed } from '@angular/core/testing';

import { RechercheProspectsService } from './recherche-prospects.service';

describe('RechercheProspectsService', () => {
  let service: RechercheProspectsService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(RechercheProspectsService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
