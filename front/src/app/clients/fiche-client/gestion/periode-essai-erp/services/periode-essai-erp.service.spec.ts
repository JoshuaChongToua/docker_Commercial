import { TestBed } from '@angular/core/testing';

import { PeriodeEssaiErpService } from './periode-essai-erp.service';

describe('PeriodeEssaiErpService', () => {
  let service: PeriodeEssaiErpService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(PeriodeEssaiErpService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
