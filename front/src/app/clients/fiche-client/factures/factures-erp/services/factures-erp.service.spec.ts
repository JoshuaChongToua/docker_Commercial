import { TestBed } from '@angular/core/testing';

import { FacturesErpService } from './factures-erp.service';

describe('FacturesErpService', () => {
  let service: FacturesErpService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(FacturesErpService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
