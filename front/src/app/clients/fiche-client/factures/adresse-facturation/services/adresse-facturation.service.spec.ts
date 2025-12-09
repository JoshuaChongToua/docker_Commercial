import { TestBed } from '@angular/core/testing';

import { AdresseFacturationService } from './adresse-facturation.service';

describe('AdresseFacturationService', () => {
  let service: AdresseFacturationService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(AdresseFacturationService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
