import { TestBed } from '@angular/core/testing';

import { OffrePersonnaliseeService } from './offre-personnalisee.service';

describe('OffrePersonnaliseeService', () => {
  let service: OffrePersonnaliseeService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(OffrePersonnaliseeService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
