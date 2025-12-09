import { TestBed } from '@angular/core/testing';

import { FacturesUrbaService } from './factures-urba.service';

describe('FacturesUrbaService', () => {
  let service: FacturesUrbaService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(FacturesUrbaService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
