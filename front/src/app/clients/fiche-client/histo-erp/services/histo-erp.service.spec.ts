import { TestBed } from '@angular/core/testing';

import { HistoErpService } from './histo-erp.service';

describe('HistoErpService', () => {
  let service: HistoErpService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(HistoErpService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
