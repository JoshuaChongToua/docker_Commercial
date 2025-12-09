import { TestBed } from '@angular/core/testing';

import { RechercheAvanceeService } from './recherche-avancee.service';

describe('RechercheAvanceeService', () => {
  let service: RechercheAvanceeService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(RechercheAvanceeService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
