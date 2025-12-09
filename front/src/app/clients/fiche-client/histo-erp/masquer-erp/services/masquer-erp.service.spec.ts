import { TestBed } from '@angular/core/testing';

import { MasquerErpService } from './masquer-erp.service';

describe('MasquerErpService', () => {
  let service: MasquerErpService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(MasquerErpService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
