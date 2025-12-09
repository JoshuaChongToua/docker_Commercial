import { TestBed } from '@angular/core/testing';

import { HistoLogsService } from './histo-logs.service';

describe('HistoErpService', () => {
  let service: HistoLogsService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(HistoLogsService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
