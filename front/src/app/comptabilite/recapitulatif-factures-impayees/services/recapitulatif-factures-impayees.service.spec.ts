import { TestBed } from '@angular/core/testing';

import { RecapitulatifFacturesImpayeesService } from './recapitulatif-factures-impayees.service';

describe('RecapitulatifFacturesImpayeesService', () => {
  let service: RecapitulatifFacturesImpayeesService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(RecapitulatifFacturesImpayeesService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
