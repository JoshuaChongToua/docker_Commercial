import { TestBed } from '@angular/core/testing';

import { RechercheFactureService } from './recherche-facture.service';

describe('RechercheFactureServiceService', () => {
  let service: RechercheFactureService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(RechercheFactureService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
