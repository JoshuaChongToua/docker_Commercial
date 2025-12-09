import { TestBed } from '@angular/core/testing';

import { PeriodeEssaiUrbaService } from './periode-essai-urba.service';

describe('PeriodeEssaiUrbaService', () => {
  let service: PeriodeEssaiUrbaService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(PeriodeEssaiUrbaService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
